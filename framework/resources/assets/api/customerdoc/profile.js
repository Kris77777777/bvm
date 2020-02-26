/**
 * @api {get} /api/customer/auth/profile Get Profile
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
 * @api {post} /api/customer/auth/profile Update Profile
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
 * @apiParam {string} [image]             Base64
 *
 * @apiExample {curl} Example usage:
{
	"name" : "Testing test ag",
	"phone_number" : "0966523286",
	"email" : "sokchea.van@codignate.com",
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
 * @api {post} /api/customer/auth/password Update Password
 * @apiVersion 1.0.0
 * @apiName UpdatePassword
 * @apiGroup Profile
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiParam {string} old_password
 * @apiParam {string} password
 * @apiParam {string} confirm_password
 *
 * @apiExample {curl} Example usage:
{
	"old_password" : "old_password",
	"password" : "password",
	"confirm_password" : "confirm_password"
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