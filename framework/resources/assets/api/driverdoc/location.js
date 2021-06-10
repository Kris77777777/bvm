/**
 * @api {post} /api/driver/location/update 1.Update location
 * @apiVersion 1.0.0
 * @apiName Update location
 * @apiGroup Location
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 * 
 * @apiParam {string} latitude      Latitude of location.
 * @apiParam {string} longitude      Longitude of location.
 *
 * @apiExample {curl} Example usage:
{
    "latitude" : "12.4639563",
    "longitude" : "102.9863922"
}
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": ""
}
 */