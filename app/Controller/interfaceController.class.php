<?php

interface JobApplicationControllerInterface
{
    public function begin_transaction();
    public function commit();
    public function rollback();
}