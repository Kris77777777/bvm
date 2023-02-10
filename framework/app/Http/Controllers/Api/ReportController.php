<?php

namespace App\Http\Controllers\Api;

use PDF;
use Exception;
use Carbon\Carbon;
use App\Core\DateLib;
use App\Model\Driver;
use App\Model\Delivery;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\Order\OrderListResource;
use App\Http\Resources\Delivery\CompletedDeliveryListResource;

class ReportController extends ApiController
{
    public function completeDeliveryReport()
    {
        try {
            $this->getParams();
            $this->params['status'] = ['completed'];
            $this->params['period'] = request('period') ?? '';
            $this->params['from_date'] = request('from_date') ?? '';
            $this->params['to_date'] = request('to_date') ?? '';
            $this->params['is_report'] = true;
            $this->params['is_next_day'] = '';
            $deliveries = Delivery::listForDriver($this->params);
            $driver = Driver::find(auth()->user()->id);
            $delivery_allowances = [];
            foreach ($deliveries as $delivery) {
                if (($delivery->second_driver && auth()->user()) && (auth()->user()->id == $delivery->second_driver->id)) {
                    $delivery_allowances[] = $delivery->second_driver_mission_allowance;
                } else {
                    $delivery_allowances[] = $delivery->allowance;
                }
            }

            return $this->ok([
                'pdf_link' => url('api/driver/delivery_report/download?period='.$this->params['period'].'&from_date='.$this->params['from_date'].'&to_date='.$this->params['from_date']),
                'from_date' => $this->getDateRange($this->params)['from_date'] ?? '',
                'to_date' => $this->getDateRange($this->params)['to_date'] ?? '',
                'driver_name' => $driver->name ?? '',
                'total_deliveries' => $deliveries->count() ?? 0,
                'total_allowance' => currency_format(array_sum($delivery_allowances)) ?? 0,
                'deliveries' => $deliveries->map(function($delivery, $key) use($delivery_allowances) {
                    $orders = OrderListResource::collection($delivery->orders);
                    $provinces = collect(json_decode(json_encode($orders)))->pluck('province');
                    if (($delivery->second_driver && auth()->user()) && (auth()->user()->id == $delivery->second_driver->id)) {
                        $allowance = $delivery->second_driver_mission_allowance;
                    } else {
                        $allowance = $delivery->allowance;
                    }
                    
                    return [
                        'delivery_date' => DateLib::convertDatetoString($delivery->delivery_date, 'd-m-y'),
                        'provinces' => $provinces ?? [],
                        'mission_allowance' => currency_format($allowance) ?? 0,
                        'mission_allowance_balance' => currency_format(array_sum($delivery_allowances)) ?? 0
                    ];
                })
            ]);
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function downloadDeliveryReport()
    {
        try {
            $this->getParams();
            $this->params['status'] = ['completed'];
            $this->params['period'] = request('period') ?? '';
            $this->params['from_date'] = request('from_date') ?? '';
            $this->params['to_date'] = request('to_date') ?? '';
            $this->params['is_report'] = true;
            $this->params['is_next_day'] = '';
            $deliveries = Delivery::listForDriver($this->params);
            $driver = Driver::find(auth()->user()->id);
            $delivery_allowances = [];
            foreach ($deliveries as $delivery) {
                if (($delivery->second_driver && auth()->user()) && (auth()->user()->id == $delivery->second_driver->id)) {
                    $delivery_allowances[] = $delivery->second_driver_mission_allowance;
                } else {
                    $delivery_allowances[] = $delivery->mission_allowance;
                }
            }

            $data = (object) [
                'from_date' => $this->getDateRange($this->params)['from_date'] ?? '',
                'to_date' => $this->getDateRange($this->params)['to_date'] ?? '',
                'driver_name' => $driver->name ?? '',
                'total_deliveries' => $deliveries->count() ?? 0,
                'total_allowance' => currency_format(array_sum($delivery_allowances)) ?? 0,
                'deliveries' => $deliveries->map(function($delivery) use ($delivery_allowances){
                    $orders = OrderListResource::collection($delivery->orders);
                    $provinces = collect(json_decode(json_encode($orders)))->pluck('province');
                    if (($delivery->second_driver && auth()->user()) && (auth()->user()->id == $delivery->second_driver->id)) {
                        $mission_allowance = $delivery->second_driver_mission_allowance;
                    } else {
                        $mission_allowance = $delivery->mission_allowance;
                    }
                    
                    return (object) [
                        'delivery_date' => DateLib::convertDatetoString($delivery->delivery_date, 'd-m-y'),
                        'provinces' => $provinces ?? [],
                        'mission_allowance' => currency_format($mission_allowance) ?? 0,
                        'mission_allowance_balance' => currency_format(array_sum($delivery_allowances)) ?? 0
                    ];
                })
            ];

            $pdf = PDF::loadView('delivery.doc.print_report', compact('data'));
            return $pdf->stream('delivery_report.pdf');

        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function getDateRange($params)
    {
        $from_date = '';
        $to_date = '';
        if($params['period'] == 1) {
            $from_date = Carbon::now()->subWeek()->format('d-m-y');
            $to_date = Carbon::now()->format('d-m-y');
        }

        if($params['period'] == 2) {
            $from_date = Carbon::now()->subMonth()->format('d-m-y');
            $to_date = Carbon::now()->format('d-m-y');
        }

        if($params['period'] == '3') {
            $from_date = Carbon::now()->subMonths(3)->format('d-m-y');
            $to_date = Carbon::now()->format('d-m-y');
        }

        if($params['from_date'] && $params['to_date']) {
            $from_date = DateLib::convertDatetoString($params['from_date'], 'd-m-y');
            $to_date = DateLib::convertDatetoString($params['to_date'], 'd-m-y');
        }

        return [
            'from_date' => $from_date,
            'to_date' => $to_date
        ];
    }
}
