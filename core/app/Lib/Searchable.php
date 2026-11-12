<?php

namespace App\Lib;

use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class Searchable
{
    public function searchable()
    {
        return function ($params, $like = true) {
            $search = request()->search;
            if (!$search) {
                return $this;
            }

            if (!is_array($params)) {
                throw new \Exception("Search parameters should be an array");
            }

            $search = $like ? "%$search%" : $search;
            $this->where(function ($q) use ($params, $search) {
                foreach ($params as $param) {
                    $relationData = explode(':', $param);
                    if (@$relationData[1]) {
                        foreach (explode(',', $relationData[1]) as $column) {
                            if (!$relationData[0]) {
                                continue;
                            }
                            $q->orWhereHas($relationData[0], function ($q) use ($column, $search) {
                                $q->where($column, 'like', $search);
                            });
                        }
                    } else {
                        $column = $param;
                        $q->orWhere($column, 'LIKE', $search);
                    }
                }
            });
            return $this;
        };
    }
    public function filter()
    {
        return function ($params) {

            if (!is_array($params)) {
                throw new \Exception("Search parameters should be an array");
            }

            foreach ($params as $param) {
                $relationData = explode(':', $param);
                $filters = array_keys(request()->all());
                if (@$relationData[1]) {
                    foreach (explode(',', $relationData[1]) as $column) {
                        if (request()->$column != null) {
                            $this->whereHas($relationData[0], function ($q) use ($column, $relationData) {
                                $q->where($column, request()->$column);
                            });
                        }
                    }
                } else {
                    $column = $param;
                    if (in_array($column, $filters) && request()->$column != null) {
                        if (gettype(request()->$column) == 'array') {
                            $this->whereIn($column, request()->$column);
                        } else {
                            $this->where($column, request()->$column);
                        }
                    }
                }
            }
            return $this;
        };
    }
    public function dateFilter()
    {
        return function ($column = 'created_at') {
            // Group 9 (FA-291): the vendor app sends from/to, not the
            // legacy `date` dash-range. Honour from/to when `date` is
            // absent so every report using this macro filters by the
            // range the user picked.
            if (!request()->date) {
                $from = request()->get('from');
                $to = request()->get('to');
                if ($from) {
                    $this->whereDate($column, '>=', $from);
                }
                if ($to) {
                    $this->whereDate($column, '<=', $to);
                }
                return $this;
            }
            try {
                $date      = explode('-', request()->date);
                $startDate = Carbon::parse(trim($date[0]))->format('Y-m-d');
                $endDate = @$date[1] ? Carbon::parse(trim(@$date[1]))->format('Y-m-d') : $startDate;
            } catch (\Exception $e) {
                throw ValidationException::withMessages(['error' => 'Invalid date format']);
            }
            return $this->whereDate($column, '>=', $startDate)->whereDate($column, '<=', $endDate);
        };
    }

    public function customDateFilter()
    {

        return function ($column = 'created_at') {
            $date = request()->$column;
            if (!$date) {
                // Group 9 (FA-291): from/to fall back to the created_at
                // range only. A bookings report calling
                // customDateFilter('check_in') must NOT also filter
                // check_in by the same range — that would silently
                // exclude bookings created in range but checking in
                // later. Other columns keep their own param.
                if ($column === 'created_at') {
                    $from = request()->get('from');
                    $to = request()->get('to');
                    if ($from) {
                        $this->whereDate($column, '>=', $from);
                    }
                    if ($to) {
                        $this->whereDate($column, '<=', $to);
                    }
                }
                return $this;
            }
            try {
                $date      = explode('-', $date);
                $startDate = Carbon::parse(trim($date[0]))->format('Y-m-d');
                $endDate = @$date[1] ? Carbon::parse(trim(@$date[1]))->format('Y-m-d') : $startDate;
            } catch (\Exception $e) {
                throw ValidationException::withMessages(['error' => 'Unauthorized action']);
            }

            return  $this->whereDate($column, '>=', $startDate)->whereDate($column, '<=', $endDate);
        };
    }
}
