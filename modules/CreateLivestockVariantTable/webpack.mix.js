const mix = require('laravel-mix');
require('laravel-mix-merge-manifest');

mix.setPublicPath('../../public').mergeManifest();

mix.js(__dirname + '/Resources/assets/js/app.js', 'js/create_livestock_variant_table.js')
    .sass( __dirname + '/Resources/assets/sass/app.scss', 'css/create_livestock_variant_table.css');

if (mix.inProduction()) {
    mix.version();
}