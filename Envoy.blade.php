@servers(['web' => 'deployer@server_ip_disini'])

@setup
    $repository = 'git@github.com:username/repo.git';
    $releases_dir = '/var/www/html/aplikasi/releases';
    $app_dir = '/var/www/html/aplikasi';
    $release = date('YmdHis');
    $new_release_dir = $releases_dir .'/'. $release;
@endsetup

@story('deploy')
    clone_repository
    run_composer
    update_symlinks
@endstory

@task('clone_repository')
    echo "1. Kloning Repository dari GitHub..."
    [ -d {{ $releases_dir }} ] || mkdir -p {{ $releases_dir }}
    git clone --depth 1 {{ $repository }} {{ $new_release_dir }}
    cd {{ $new_release_dir }}
@endtask

@task('run_composer')
    echo "2. Instalasi Dependensi Tanpa Dev..."
    cd {{ $new_release_dir }}
    composer install --prefer-dist --no-scripts -q -o --no-dev
@endtask

@task('update_symlinks')
    echo "3. Pembaruan Symlink Zero-Downtime Secara Atomik..."
    ln -nfs {{ $app_dir }}/.env {{ $new_release_dir }}/.env
    rm -rf {{ $new_release_dir }}/storage
    ln -nfs {{ $app_dir }}/storage {{ $new_release_dir }}/storage
    
    ln -nfs {{ $new_release_dir }} {{ $app_dir }}/current
    
    cd {{ $app_dir }}/current
    php artisan migrate --force
    php artisan optimize:clear
    php artisan queue:restart
@endtask
