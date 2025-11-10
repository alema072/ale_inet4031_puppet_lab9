<?php
phpinfo();
?>

file { '/var/www/html/phpinfo.php':
  source => '/home/alema072/ale_inet4031_puppet_lab9/phpinfo.php',
  notify  => Service['apache2'],
  require => [Package['apache2']],

}
