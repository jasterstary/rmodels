<?php

namespace JasterStary\RModels\Observers;

use RedBeanPHP\Observer;
use RedBeanPHP\OODBBean;

class ReadonlyGuard implements Observer {

    public function onEvent(mixed $event, mixed $bean) {
        throw new \RuntimeException("Database is read-only ($event on {$bean->getMeta('type')})");
    }

}
