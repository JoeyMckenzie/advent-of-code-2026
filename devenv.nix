{ pkgs, lib, inputs, ... }:

{
  languages.php = {
    enable = true;
    package = inputs.phps.packages.${pkgs.stdenv.system}.php86.buildEnv {
      # PSL (php-standard-library) requires bcmath and intl on top of the defaults.
      extensions = { all, enabled }: lib.unique (enabled ++ (with all; [ bcmath intl ]));
      extraConfig = ''
        memory_limit = -1
      '';
    };
  };

  enterShell = ''
    [ -d vendor ] || composer install --no-interaction --no-progress
    php --version | head -1
  '';

  enterTest = ''
    php -r 'exit(PHP_MAJOR_VERSION === 8 && PHP_MINOR_VERSION === 6 ? 0 : 1);'
    composer check
  '';
}
