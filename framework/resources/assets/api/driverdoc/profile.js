/**
 * @api {get} /api/driver/auth/profile Get Profile
 * @apiVersion 1.0.0
 * @apiName Get Profile
 * @apiGroup Profile
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": {
        "id": 4,
        "name": "Testing test ag",
        "email": "sokchea.van@codignate.com",
        "address": "Test",
        "phone_number": null,
        "gender": "Male",
        "driver_image": "http://bvm-project.dev/uploads/a47cba03-3d30-478e-af8a-564198ab734b.png"
    }
}
 */

/**
 * @api {post} /api/driver/auth/profile Update Profile
 * @apiVersion 1.0.0
 * @apiName Update Profile
 * @apiGroup Profile
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiParam {string} [name]            Name
 * @apiParam {string} [phone_number]      Phone Number
 * @apiParam {string} [email]             Email
 * @apiParam {string} [password]        Password
 * @apiParam {string} [image]             Image
 *
 * @apiExample {curl} Example usage:
{
	"name" : "Testing test ag",
	"phone_number" : "0966523286",
	"email" : "sokchea.van@codignate.com",
	"password" : "password",
	"image" : "base 64................."
}
 *
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": {
        "id": 4,
        "name": "Testing test ag",
        "email": "sokchea.van@codignate.com",
        "address": "Test",
        "phone_number": null,
        "gender": "Male",
        "driver_image": "http://bvm-project.dev/uploads/a47cba03-3d30-478e-af8a-564198ab734b.png"
    }
}
 */

/**
 * @api {post} /api/driver/auth/profile/location Update Location
 * @apiVersion 1.0.0
 * @apiName UpdateLocation
 * @apiGroup Profile
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiParam {decimal} latitude
 * @apiParam {decimal} longitude
 *
 * @apiExample {curl} Example usage:
{
	"latitude" : 15.123456789,
	"longitude" : 104.234567891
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