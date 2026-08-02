<?php

namespace Core;

class DbTransaction
{

    protected static $onCommitAction = [];
    protected static $onErrorAction = [];
    protected static $onErrorRepsonseAction = [];
    protected static $onRollbackAction = [];
    protected static $onFinishAction = [];

    public static function onCommit($action, $id = null)
    {
        $id ??= self::generateActionId();
        self::$onCommitAction[$id] = $action;
        return $id;
    }

    public static function onError($action, $id = null)
    {
        $id ??= self::generateActionId();
        self::$onErrorAction[$id] = $action;
        return $id;
    }

    public static function onErrorRepsonse($action, $id = null)
    {
        $id ??= self::generateActionId();
        self::$onErrorRepsonseAction[$id] = $action;
    }

    public static function onRollback($action, $id = null)
    {
        $id ??= self::generateActionId();
        self::$onRollbackAction[$id] = $action;
        return $id;
    }

    public static function onFinishAction($action, $id = null)
    {
        $id ??= self::generateActionId();
        self::$onFinishAction[$id] = $action;
        return $id;
    }

    public static function execCommitAction()
    {
        foreach (self::$onCommitAction as $action) {
            $action();
        }

        self::$onCommitAction = [];
    }

    public static function execErrorAction()
    {
        foreach (self::$onErrorAction as $action) {
            $action();
        }

        self::$onErrorAction = [];
    }

    public static function execErrorResponseAction()
    {
        foreach (self::$onErrorRepsonseAction as $action) {
            $action();
        }

        self::$onErrorRepsonseAction = [];
    }

    public static function execRollbackAction()
    {
        foreach (self::$onRollbackAction as $action) {
            $action();
        }

        self::$onRollbackAction = [];
    }

    public static function execFinishAction()
    {
        foreach (self::$onFinishAction as $action) {
            $action();
        }

        self::$onFinishAction = [];
    }

    protected static function generateActionId()
    {
        $timestamp = date('YmdHis');
        $id = str()->random(16);
        return $timestamp.'_'.$id;
    }
}