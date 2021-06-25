/**
 * @api {get} /api/driver/delivery/list 1.List Delivery
 * @apiVersion 1.0.0
 * @apiName ListDelivery
 * @apiGroup Delivery
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiParam {integer} [offset]      Offset of list driver
 * @apiParam {integer} [limit]       Limit of list driver
 * @apiParam {string} [is_next_day]  Filter. Boolean True|False
 * @apiParam {string} [status]       Status of delivery inclue: `confirmed`, `start_delivery`, `completed`
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": {
        "list": [
            {
                "id": 8,
                "status": "confirmed",
                "fuel_for_mission": 50,
                "mission_allowance": "50.00",
                "has_delivery_note": true, //បណ្ណបញ្ចេញឃ្លាំង
                "has_custom_delivery_note": true, //បណ្ណគយ
                "second_driver_name": "Viech Sross",
                "distance": 200,
                "provinces": [
                    "ខេត្តតាកែវ"
                ],
                "is_visible": true
            },
            {
                "id": 7,
                "status": "confirmed",
                "fuel_for_mission": 40,
                "mission_allowance": "70.00",
                "has_delivery_note": false,
                "has_custom_delivery_note": false,
                "second_driver_name": "Phan Saorin",
                "distance": 100,
                "provinces": [
                    "ខេត្តបន្ទាយមានជ័យ"
                ],
                "is_visible": false
            }
        ],
        "total": 2
    }
}
 */

/**
 * @api {get} /api/driver/delivery/show/{id} 2.Show Delivery
 * @apiVersion 1.0.0
 * @apiName ShowDelivery
 * @apiGroup Delivery
 *
 * @apiHeader {string} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 * 
 * @apiParam {integer} id           Id of delivery.
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": {
        "id": 9,
        "status": "start_delivery",
        "direction": "Road33",
        "order_total": 1,
        "first_station_id": 1,
        "orders": [
            {
                "id": 9,
                "start_date": "24-05-2021 03:40",
                "arrived_date": "24-05-2021 11:40",
                "customer": "sross",
                "distance": 200,
                "station": "Station1",
                "station_id": 1,
                "address": "Ou Krouch Village Boeng Reang Commune Kamrieng District Battambang Province",
                "province": "Battambang",
                "products": [
                    {
                        "id": 14,
                        "name": "DO",
                        "amount": "1000.00",
                        "image": "http://bvm-dev.me/uploads/d3f7eceb-b3c1-4ba6-9a1f-f2da811b8484.png"
                    },
                    {
                        "id": 15,
                        "name": "EA95",
                        "amount": "2000.00",
                        "image": ""
                    }
                ],
                "is_enable": false
            }
        ]
    }
}
 */

/**
 * @api {post} /api/driver/delivery/start/{id} 3.Start Delivery
 * @apiVersion 1.0.0
 * @apiName StartDelivery
 * @apiGroup Delivery
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 * 
 * @apiParam {integer} id           Id of delivery.
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": {
        "delivery_id": 10,
        "station_id": 14
    }
}
 */

/**
 * @api {post} /api/driver/delivery/complete/{id} 4. Complete Delivery
 * @apiVersion 1.0.0
 * @apiName Complete Delivery
 * @apiGroup Delivery
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 * 
 * @apiParam {integer} id           Id of delivery.
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": ""
}
 */

/**
 * @api {get} /api/driver/delivery/{delivery_id}/station/{station_id} 5.Show Delivery Station
 * @apiVersion 1.0.0
 * @apiName Show Delivery Station
 * @apiGroup Delivery
 *
 * @apiHeader {string} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 * 
 * @apiParam {integer} delivery_id           Id of delivery.
 * @apiParam {integer} station_id           Id of station.
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": {
        "delivery_id": 10,
        "status": "start_delivery",
        "station_id" => 1,
        "station_status": "in_progress", //Note: status include: 'in_progress', 'arrived', 'drop_off', 'completed'
        "station": "Station1",
        "customer": "sross",
        "phone_number": "0962201242",
        "total_amount": 3000,
        "arrive_thirty_km_date": "25-05-21 03:02",
        "start_date": "25-05-21 03:02",
        "arrive_date": "25-05-21 03:06",
        "drop_off_date": "25-05-21 03:09",
        "finish_date": "25-05-21 03:10",
        "is_latest": true,
        "orders": [
            {
                "id": 14,
                "name": "DO",
                "amount": "1000.00",
                "image": "http://bvm-dev.me/uploads/d3f7eceb-b3c1-4ba6-9a1f-f2da811b8484.png"
            },
            {
                "id": 15,
                "name": "EA95",
                "amount": "2000.00",
                "image": ""
            }
        ],
        "latitude" : "12.4639563",
        "longitude" : "102.9863922"
    }
}
 */

/**
 * @api {post} /api/driver/delivery/{delivery_id}/arrive/{station_id} 6.Arrived station
 * @apiVersion 1.0.0
 * @apiName Arrived station
 * @apiGroup Delivery
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 * 
 * @apiParam {integer} delivery_id           Id of delivery.
 * @apiParam {integer} station_id           Id of station.
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": ""
}
 */

/**
 * @api {post} /api/driver/delivery/{delivery_id}/drop_off/{station_id} 7.Drop off product in station
 * @apiVersion 1.0.0
 * @apiName Drop off product in station
 * @apiGroup Delivery
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 * 
 * @apiParam {integer} delivery_id           Id of delivery.
 * @apiParam {integer} station_id           Id of station.
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": ""
}
 */

/**
 * @api {post} /api/driver/delivery/{delivery_id}/complete/{station_id} 8.Complete mission at station
 * @apiVersion 1.0.0
 * @apiName Complete mission at station
 * @apiGroup Delivery
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 * 
 * @apiParam {integer} delivery_id           Id of delivery.
 * @apiParam {integer} station_id           Id of station.
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": ""
}
 */
