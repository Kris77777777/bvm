/**
 * @api {post} /api/customer/auth/forget 1. Forget Password
 * @apiVersion 1.0.0
 * @apiName ForgetPassword
 * @apiGroup Forget
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 *
 * @apiParam {String} email         email: devtest012@gmail.com
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": {
        "email": "cemy@mailinator.com",
        "verify_code": "6964",
        "expire_at": "2020-02-24T02:29:50.587899Z",
        "id": 6
    }
}
 * @apiErrorExample  Response (example):
 HTTP/1.1 400 Bad Request
{
    "success": false,
    "message": "Invalid email address"
}
 */

/**
 * @api {post} /api/customer/auth/forget/verify 2. Verify
 * @apiVersion 1.0.0
 * @apiName Verify
 * @apiGroup Forget
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 *
 * @apiParam {String} email         email
 * @apiParam {String} code         code
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
 {
    "success": true,
    "data": {
        "token": "517c99048cf66dde0d821f2489edf80cff1dbad6b59f5e336b0ecd54d32479b2"
    }
}
 * @apiErrorExample  Response (example):
 HTTP/1.1 400 Bad Request
 {
    "success": false,
    "message": "The verify code's expired."
}
 */

/**
 * @api {post} /api/customer/auth/forget/reset 3. Reset Password
 * @apiVersion 1.0.0
 * @apiName ResetPassword
 * @apiGroup Forget
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 *
 * @apiParam {String} email         email
 * @apiParam {String} token         token
 * @apiParam {String} password      password
 * @apiParam {String} confirm_password      confirm password
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": "Reset password successfully"
}
 * @apiErrorExample  Response (example):
 HTTP/1.1 400 Bad Request
{
    "success": false,
    "message": "Expired token"
}
 */