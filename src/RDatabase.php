<?php

namespace JasterStary\RModels;

use \RedBeanPHP\R as R;
use \JasterStary\RModels\RLogger;
use \JasterStary\RModels\Observers\ReadonlyGuard;

class RDatabase {

    protected RLogger $ml;

    function start(string $conn, string $user, string $pass, bool $unfreezed = false) {//getenv('DB_CONN'),getenv('DB_USER'),getenv('DB_PASS')
      R::setup($conn, $user, $pass);
      R::freeze(!$unfreezed);
      return $this;
    }

    function addDatabase(string $key, string $conn, string $user, string $pass, bool $readonly = true) {
      R::addDatabase($key, $conn, $user, $pass);
      $currentDB = R::$currentDB;
      if ($readonly) {
        R::selectDatabase($key);
        $oodb = R::getRedBean();
        $guard = new ReadonlyGuard();
        $oodb->addEventListener('update', $guard);
        $oodb->addEventListener('delete', $guard);
        R::selectDatabase($currentDB);
      }
      return $this;
    }

    function selectDatabase(string $key) {
      R::selectDatabase($key);
      return $this;
    }

    function log(string $writablePath) {//getenv('DB_WRITABLE')
      $writablePath = realpath($writablePath);
      $this->ml = new RLogger( sprintf( $writablePath.'/migration_%s.sql', date('Y-m-d') ) );
      R::getDatabaseAdapter()
            ->getDatabase()
            ->setLogger($this->ml)
            ->setEnableLogging(TRUE);
      //R::debug( TRUE, 1 );
      return $this;
    }

    function configure(array $cfg, string $name = 'rdb') {
      if (!isset($cfg[$name])) return $this;
      if (!is_array($cfg[$name])) return $this;
      $cfg = $cfg[$name];

      return $this;
    }

    function getLog() {
      return $this->ml->dump();
    }


}
