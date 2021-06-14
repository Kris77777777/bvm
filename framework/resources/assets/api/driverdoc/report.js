/**
 * @api {get} /api/driver/delivery_report/list 1.Get completed delivery report
 * @apiVersion 1.0.0
 * @apiName Get completed delivery report
 * @apiGroup Report
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 * 
 * @apiParam {integer} [period]      Filter by period. `1` = `1week`, `2` = `1month`, `3` = `3months`
 * @apiParam {string} [from_date]    Filter by from date. ex: 2021-06-14
 * @apiParam {string} [to_date]      Filter by to date. ex: 2021-06-20
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": {
        "pdf_link": "http://bvm-dev.me/driver/delivery_report/download?period=1&from_date&to_date",
        "from_date": "20-05-21",
        "to_date": "27-05-21",
        "driver_name": "sross viech",
        "total_deliveries": 2,
        "total_allowance": "250,000.00",
        "deliveries": [
            {
                "delivery_date": "24-05-21",
                "provinces": [
                    "Takeo"
                ],
                "mission_allowance": "50,000.00",
                "mission_allowance_balance": "50,000.00"
            },
            {
                "delivery_date": "24-05-21",
                "provinces": [
                    "Battambang",
                    "Battambang"
                ],
                "mission_allowance": "200,000.00",
                "mission_allowance_balance": "250,000.00"
            }
        ]
    }
}
 */

