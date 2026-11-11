{{--
    Legacy layout alias.

    A small number of owner views (e.g. owner.reports.custom.index) extend
    'owner.layout' instead of 'owner.layouts.app'. This file keeps that name
    working by passing through to the standard owner layout, which yields
    the 'panel' section those views define. Do not add markup here; the
    real layout lives in owner/layouts/app.blade.php.
--}}
@extends('owner.layouts.app')
