param([ValidateRange(1024, 65535)] [int] $Port = 8000)

$ErrorActionPreference = 'Stop'

function Test-LocalPort([int] $Port) {
    $client = [Net.Sockets.TcpClient]::new()
    try {
        $client.Connect('127.0.0.1', $Port)
        return $true
    } catch [Net.Sockets.SocketException] {
        return $false
    } finally {
        $client.Dispose()
    }
}

Set-Location -LiteralPath $PSScriptRoot
$demoUrl = "http://127.0.0.1:$Port"
$demoDatabase = 'ecommerce_ballestech_demo'
$mysqlFolder = 'C:\laragon\bin\mysql\mysql-8.4.3-winx64'

foreach ($requiredFile in '.env', 'vendor/autoload.php') {
    if (!(Test-Path -LiteralPath $requiredFile -PathType Leaf)) {
        throw "Falta $requiredFile. Completá la instalación local indicada en el README."
    }
}
if (Test-LocalPort $Port) {
    throw "El puerto $Port está en uso. Cerrá el servidor anterior o ejecutá el comando con -Port 8001."
}

$php = Get-Command php.exe -ErrorAction SilentlyContinue
$phpPath = if ($php) { $php.Source } else { 'C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' }
if (!(Test-Path -LiteralPath $phpPath -PathType Leaf)) {
    throw 'No se encontró PHP. Ejecutá el comando desde la terminal de Laragon.'
}
if (Test-Path -LiteralPath 'public/hot') {
    throw 'Vite está en modo desarrollo. Cerrá npm run dev antes de iniciar la demo con los estilos compilados.'
}
if (!(Test-Path -LiteralPath 'public/build/manifest.json' -PathType Leaf)) {
    Write-Host 'Compilando los recursos de la demo...'
    & npm.cmd run build
    if ($LASTEXITCODE -ne 0) { throw 'Falló la compilación de Vite.' }
}

if (!(Test-LocalPort 3306)) {
    Write-Host 'Iniciando MySQL de Laragon...'
    $mysql = Start-Process -FilePath "$mysqlFolder\bin\mysqld.exe" `
        -ArgumentList "--defaults-file=$mysqlFolder\my.ini" -WindowStyle Hidden -PassThru

    $deadline = (Get-Date).AddSeconds(30)
    do {
        Start-Sleep -Milliseconds 300
        if ($mysql.HasExited) { throw 'MySQL se cerró durante el inicio. Revisá el servicio desde Laragon.' }
        $mysqlReady = Test-LocalPort 3306
    } until ($mysqlReady -or (Get-Date) -ge $deadline)
    if (!$mysqlReady) { throw 'MySQL no respondió en el puerto 3306.' }
}

$env:DB_CONNECTION = 'mysql'
$env:DB_HOST = '127.0.0.1'
$env:DB_PORT = '3306'
$env:DB_DATABASE = $demoDatabase
$env:APP_URL = $demoUrl

$check = @'
if (\Illuminate\Support\Facades\DB::connection()->getDatabaseName() !== 'ecommerce_ballestech_demo') {
    throw new \RuntimeException('Laravel está usando otra base. Revisá si la configuración está cacheada.');
}
\App\Models\User::where('email', 'admin@ballestech.com')->where('role', 'admin')->firstOrFail();
'@
& $phpPath artisan tinker "--execute=$check"
if ($LASTEXITCODE -ne 0) { throw "No se pudo verificar la base de demostración $demoDatabase." }

Write-Host "Tienda: $demoUrl/tienda/catalogo"
Write-Host "Panel:  $demoUrl/login"
Write-Host 'Para detener Laravel, presioná Ctrl+C en esta terminal.'
& $phpPath artisan serve --host=127.0.0.1 "--port=$Port" --tries=1
exit $LASTEXITCODE
