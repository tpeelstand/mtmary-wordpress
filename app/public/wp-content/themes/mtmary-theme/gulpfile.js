const gulp = require('gulp');
const concat = require('gulp-concat');
const cssnano = require('gulp-cssnano');
const uglify = require('gulp-uglify');
const rename = require('gulp-rename');

// CSS Task - Concatenate and minify
gulp.task('css', function() {
  return gulp.src('src/css/**/*.css')
    .pipe(concat('main.css'))
    .pipe(cssnano())
    .pipe(gulp.dest('dist'));
});

// JS Task - Minify individual files and rename to .min.js
gulp.task('js', function() {
  return gulp.src('js/**/*.js')
    .pipe(uglify())
    .pipe(rename({ suffix: '.min' }))
    .pipe(gulp.dest('dist/js'));
});

// Watch Task - Watch both CSS and JS
gulp.task('watch', function() {
  gulp.watch('src/css/**/*.css', gulp.series('css'));
  gulp.watch('js/**/*.js', gulp.series('js'));
});