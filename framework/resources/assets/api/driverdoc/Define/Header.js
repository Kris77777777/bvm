/**
 * @apiDefine AuthorizationHeader
 *
 * @apiHeader {string} Authorize    Authorize token for requesting API.
 */

/**
 * @apiDefine AuthHeader
 *
 * @apiHeader {string} Auth             Access token from user login.
 */

/**
 * @apiDefine PostHeaderWithoutAuth
 *
 * @apiHeader {string} Authorize    Authorize token for requesting API.
 * @apiHeader {string} Auth             Access token from user login.
 * @apiHeader {string} Content-Type     `application/x-www-form-urlencoded`
 * @apiHeader {string} Accept           `application/json`
 * @apiHeader {string} lang=en         locale language for response. `en` || `km`
 */

/**
 * @apiDefine PostHeader
 *
 * @apiHeader {string} Authorize    Authorize token for requesting API.
 * @apiHeader {string} Auth             Access token from user login.
 * @apiHeader {string} Content-Type     `application/x-www-form-urlencoded`
 * @apiHeader {string} Accept           `application/json`
 * @apiHeader {string} lang=en         locale language for response. `en` || `km`
 */


/**
 * @apiDefine GetHeaderWithoutAuth
 *
 * @apiHeader {string} Authorize    Authorize token for requesting API.
 * @apiHeader {string} Accept           `application/json`
 * @apiHeader {string} lang=en         locale language for response. `en` || `km`
 */


/**
 * @apiDefine GetHeader
 *
 * @apiHeader {string} Authorize    Authorize token for requesting API.
 * @apiHeader {string} Auth             Access token from user login.
 * @apiHeader {string} Accept           `application/json`
 * @apiHeader {string} Locale=en         locale language for response. `en` || `km`
 */
