<?php

namespace App\Core\Api;

class ListingHelper
{
    /**
     * @param $data
     * @param $params
     * @return mixed
     */
    public static function sortList($data, $params)
    {
        if (filled($params['order'])) {
            return $data->orderBy($params['order'], $params['sort']);
        }

        return $data->orderBy('created_at', 'desc');
    }

    /**
     * @param $data
     * @param $params
     * @return mixed
     */
    public static function offsetLimit($data, $params)
    {
        return $data
            ->offset($params['offset'])
            ->limit($params['limit'])
            ->get();
    }

    /**
     * @param $list
     * @param $params
     * @return array
     */
    public static function getListTotalBySortLimit($list, $params)
    {
        $total = $list->count();

        if(!isset($params['export']) || !$params['export']) {
            $list = self::getListBySortLimit($list, $params);
        } else {
            $list = self::sortList($list, $params)->get();
        }

        return compact('list', 'total');
    }

    /**
     * @param $list
     * @param $params
     * @return mixed
     */
    public static function getListBySortLimit($list, $params)
    {
        return self::offsetLimit(self::sortList($list, $params), $params);
    }
}