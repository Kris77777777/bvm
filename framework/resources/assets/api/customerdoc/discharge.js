/**
 * @api {get} /api/customer/discharge/list List Discharge
 * @apiVersion 1.0.0
 * @apiName ListDischarge
 * @apiGroup Discharge
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiParam {integer} [type]        Type of Discharge

 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": [
        {
            "id": 1,
            "type": "type",
            "description": "description english",
            "image": "http://bvm.test/uploads/34f01d7b-433d-4dac-b537-8eac7e55efdd.jpg"
        },
        {
            "id": 2,
            "type": "type",
            "description": "english",
            "image": "http://bvm.test/uploads/e7e72894-07be-4374-83f8-9b0e955ff690.jpg"
        }
    ]
}
 */

 /**
  * @api {post} {{url}}/api/customer/discharge/{id}/store Discharge Order
  * @apiVersion 1.0.0
  * @apiName Discharge Order
  * @apiGroup Discharge
  *
  * @apiHeader {String} Authorize    Authorize token for requesting API.
  * @apiHeader {String} Auth         Authentication token for requesting API.
  *
  * @apiParam {integer} id       Order ID in booking detail
  *
  * @apiExample {curl} Example usage:
 {
     "discharge_ids": [1,2,3]
 }
  *
  *
  * @apiSuccessExample  Response (example):
  HTTP/1.1 200 Success Request
 {
     "success": true,
     "data": null
 }
  */