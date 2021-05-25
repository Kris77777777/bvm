/**
 * @api {get} /api/driver/delivery/list 1.List Delivery
 * @apiVersion 1.0.0
 * @apiName ListDelivery
 * @apiGroup Delivery
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiParam {integer} status      Status eg: pending|delivery|coming_up|completed
 * @apiParam {integer} [offset]      Offset of list driver
 * @apiParam {integer} [limit]       Limit of list driver
 * @apiParam {string} [is_next_day]      Filter. Boolean True|False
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
                ]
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
                ]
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
                ]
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
    "data": ""
}
 */

/**
 * @api {post} /api/driver/delivery/return/{id} 4.Return
 * @apiVersion 1.0.0
 * @apiName ReturnDelivery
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
 * @api {post} /api/driver/delivery/arrive_parking/{id} 5.Arrived parking
 * @apiVersion 1.0.0
 * @apiName ArrivedParkingDelivery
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