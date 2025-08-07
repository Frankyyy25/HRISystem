<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>HRIS Web Server API Documentation</title>

    <link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.style.css") }}" media="screen">
    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.print.css") }}" media="print">

    <script src="https://cdn.jsdelivr.net/npm/lodash@4.17.10/lodash.min.js"></script>

    <link rel="stylesheet"
          href="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/styles/obsidian.min.css">
    <script src="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/highlight.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jets/0.14.1/jets.min.js"></script>

    <style id="language-style">
        /* starts out as display none and is replaced with js later  */
                    body .content .bash-example code { display: none; }
                    body .content .javascript-example code { display: none; }
            </style>

    <script>
        var tryItOutBaseUrl = "http://localhost:8082";
        var useCsrf = Boolean();
        var csrfUrl = "/sanctum/csrf-cookie";
    </script>
    <script src="{{ asset("/vendor/scribe/js/tryitout-5.2.1.js") }}"></script>

    <script src="{{ asset("/vendor/scribe/js/theme-default-5.2.1.js") }}"></script>

</head>

<body data-languages="[&quot;bash&quot;,&quot;javascript&quot;]">

<a href="#" id="nav-button">
    <span>
        MENU
        <img src="{{ asset("/vendor/scribe/images/navbar.png") }}" alt="navbar-image"/>
    </span>
</a>
<div class="tocify-wrapper">
    
            <div class="lang-selector">
                                            <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                            <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                    </div>
    
    <div class="search">
        <input type="text" class="search" id="input-search" placeholder="Search">
    </div>

    <div id="toc">
                    <ul id="tocify-header-introduction" class="tocify-header">
                <li class="tocify-item level-1" data-unique="introduction">
                    <a href="#introduction">Introduction</a>
                </li>
                            </ul>
                    <ul id="tocify-header-authenticating-requests" class="tocify-header">
                <li class="tocify-item level-1" data-unique="authenticating-requests">
                    <a href="#authenticating-requests">Authenticating requests</a>
                </li>
                            </ul>
                    <ul id="tocify-header-common" class="tocify-header">
                <li class="tocify-item level-1" data-unique="common">
                    <a href="#common">Common</a>
                </li>
                                    <ul id="tocify-subheader-common" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="common-POSTapi-common-login">
                                <a href="#common-POSTapi-common-login">Login Auth</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="common-POSTapi-common-get-notifications">
                                <a href="#common-POSTapi-common-get-notifications">Notifications lists</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-employee-leave-requests" class="tocify-header">
                <li class="tocify-item level-1" data-unique="employee-leave-requests">
                    <a href="#employee-leave-requests">Employee Leave Requests</a>
                </li>
                                    <ul id="tocify-subheader-employee-leave-requests" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="employee-leave-requests-POSTapi-employees-apply-for-leave">
                                <a href="#employee-leave-requests-POSTapi-employees-apply-for-leave">Application for leave.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="employee-leave-requests-POSTapi-employees-get-leave-requests-lists">
                                <a href="#employee-leave-requests-POSTapi-employees-get-leave-requests-lists">Get Leave Requests Lists</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="employee-leave-requests-POSTapi-employees-get-leave-requests-details">
                                <a href="#employee-leave-requests-POSTapi-employees-get-leave-requests-details">Get Leave Request Details</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="employee-leave-requests-POSTapi-employees-get-leaves-summary-report">
                                <a href="#employee-leave-requests-POSTapi-employees-get-leaves-summary-report">Get Leaves Summary Report</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="employee-leave-requests-POSTapi-employees-get-my-leaves">
                                <a href="#employee-leave-requests-POSTapi-employees-get-my-leaves">Get My Leave Requests</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="employee-leave-requests-POSTapi-employees-cancel-leave-request">
                                <a href="#employee-leave-requests-POSTapi-employees-cancel-leave-request">Cancel Leave Request</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="employee-leave-requests-POSTapi-employees-update-leave-request-status">
                                <a href="#employee-leave-requests-POSTapi-employees-update-leave-request-status">Update leave request status</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-employees" class="tocify-header">
                <li class="tocify-item level-1" data-unique="employees">
                    <a href="#employees">Employees</a>
                </li>
                                    <ul id="tocify-subheader-employees" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="employees-POSTapi-employees-get-employee-details">
                                <a href="#employees-POSTapi-employees-get-employee-details">Get Employee Details</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="employees-POSTapi-employees-delete-other-files">
                                <a href="#employees-POSTapi-employees-delete-other-files">Delete Employee Other Files</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="employees-POSTapi-employees-get-employees-lists">
                                <a href="#employees-POSTapi-employees-get-employees-lists">Get Employees Lists</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-endpoints" class="tocify-header">
                <li class="tocify-item level-1" data-unique="endpoints">
                    <a href="#endpoints">Endpoints</a>
                </li>
                                    <ul id="tocify-subheader-endpoints" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="endpoints-POSTapi-files-message_upload">
                                <a href="#endpoints-POSTapi-files-message_upload">POST api/files/message_upload</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-employees-add-employee">
                                <a href="#endpoints-POSTapi-employees-add-employee">Handle the incoming request.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-employees-generate-account">
                                <a href="#endpoints-POSTapi-employees-generate-account">Handle the incoming request.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-employees-update-employee-details">
                                <a href="#endpoints-POSTapi-employees-update-employee-details">Handle the incoming request.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-employees-get-basic-info">
                                <a href="#endpoints-POSTapi-employees-get-basic-info">Handle the incoming request.</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-users" class="tocify-header">
                <li class="tocify-item level-1" data-unique="users">
                    <a href="#users">Users</a>
                </li>
                                    <ul id="tocify-subheader-users" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="users-POSTapi-users-get-user-details">
                                <a href="#users-POSTapi-users-get-user-details">Get User Details</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="users-POSTapi-users-update-user-details">
                                <a href="#users-POSTapi-users-update-user-details">Update User Details</a>
                            </li>
                                                                        </ul>
                            </ul>
            </div>

    <ul class="toc-footer" id="toc-footer">
                    <li style="padding-bottom: 5px;"><a href="{{ route("scribe.postman") }}">View Postman collection</a></li>
                            <li style="padding-bottom: 5px;"><a href="{{ route("scribe.openapi") }}">View OpenAPI spec</a></li>
                <li><a href="http://github.com/knuckleswtf/scribe">Documentation powered by Scribe ✍</a></li>
    </ul>

    <ul class="toc-footer" id="last-updated">
        <li>Last updated: June 22, 2025</li>
    </ul>
</div>

<div class="page-wrapper">
    <div class="dark-box"></div>
    <div class="content">
        <h1 id="introduction">Introduction</h1>
<aside>
    <strong>Base URL</strong>: <code>http://localhost:8082</code>
</aside>
<pre><code>This documentation aims to provide all the information you need to work with our API.

&lt;aside&gt;As you scroll, you'll see code examples for working with the API in different programming languages in the dark area to the right (or as part of the content on mobile).
You can switch the language used with the tabs at the top right (or from the nav menu at the top left on mobile).&lt;/aside&gt;</code></pre>

        <h1 id="authenticating-requests">Authenticating requests</h1>
<p>This API is not authenticated.</p>

        <h1 id="common">Common</h1>

    

                                <h2 id="common-POSTapi-common-login">Login Auth</h2>

<p>
</p>

<p>This endpoint is for login authentication for the user.</p>

<span id="example-requests-POSTapi-common-login">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8082/api/common/login" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"email\": \"johndoe@mail.com\",
    \"password\": \"password123\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8082/api/common/login"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "email": "johndoe@mail.com",
    "password": "password123"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-common-login">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;users_data&quot;: [],
    &quot;status&quot;: null,
    &quot;message&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-common-login" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-common-login"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-common-login"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-common-login" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-common-login">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-common-login" data-method="POST"
      data-path="api/common/login"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-common-login', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-common-login"
                    onclick="tryItOut('POSTapi-common-login');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-common-login"
                    onclick="cancelTryOut('POSTapi-common-login');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-common-login"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/common/login</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-common-login"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-common-login"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-common-login"
               value="johndoe@mail.com"
               data-component="body">
    <br>
<p>The email address of the user. Must be a valid email address. Example: <code>johndoe@mail.com</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="POSTapi-common-login"
               value="password123"
               data-component="body">
    <br>
<p>The password of the user. Example: <code>password123</code></p>
        </div>
        </form>

                    <h2 id="common-POSTapi-common-get-notifications">Notifications lists</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>This endpoint allows the users to retrieve their notifications.</p>

<span id="example-requests-POSTapi-common-get-notifications">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8082/api/common/get-notifications" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"type\": 1,
    \"read_flg\": 0,
    \"login_token\": \"OBGWDJ8DN05N4RRMMGG0\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8082/api/common/get-notifications"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "type": 1,
    "read_flg": 0,
    "login_token": "OBGWDJ8DN05N4RRMMGG0"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-common-get-notifications">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: [],
    &quot;has_next&quot;: false,
    &quot;status&quot;: null,
    &quot;message&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-common-get-notifications" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-common-get-notifications"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-common-get-notifications"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-common-get-notifications" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-common-get-notifications">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-common-get-notifications" data-method="POST"
      data-path="api/common/get-notifications"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-common-get-notifications', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-common-get-notifications"
                    onclick="tryItOut('POSTapi-common-get-notifications');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-common-get-notifications"
                    onclick="cancelTryOut('POSTapi-common-get-notifications');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-common-get-notifications"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/common/get-notifications</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-common-get-notifications"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-common-get-notifications"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>type</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="type"                data-endpoint="POSTapi-common-get-notifications"
               value="1"
               data-component="body">
    <br>
<p>The type of notifications to retrieve. if not provided, all types will be returned. 1 - for all notifications, 2 - for leave request. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>read_flg</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="read_flg"                data-endpoint="POSTapi-common-get-notifications"
               value="0"
               data-component="body">
    <br>
<p>Filter notifications by read status. 0 for unread, 1 for read. Default value is 0. Example: <code>0</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>login_token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="login_token"                data-endpoint="POSTapi-common-get-notifications"
               value="OBGWDJ8DN05N4RRMMGG0"
               data-component="body">
    <br>
<p>The login token of the user making the request. Example: <code>OBGWDJ8DN05N4RRMMGG0</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>account_type</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="account_type"                data-endpoint="POSTapi-common-get-notifications"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>user_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_id"                data-endpoint="POSTapi-common-get-notifications"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="employee_id"                data-endpoint="POSTapi-common-get-notifications"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
        </form>

                <h1 id="employee-leave-requests">Employee Leave Requests</h1>

    

                                <h2 id="employee-leave-requests-POSTapi-employees-apply-for-leave">Application for leave.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>This endpoint allows employees to apply for a leave request.</p>

<span id="example-requests-POSTapi-employees-apply-for-leave">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8082/api/employees/apply-for-leave" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"commutation\": 1,
    \"leave_type\": 2,
    \"leave_details_type\": 3,
    \"leave_details_specify\": \"Medical leave for treatment\",
    \"from_date\": \"2023-10-01\",
    \"to_date\": \"2023-10-10\",
    \"login_token\": \"OBGWDJ8DN05N4RRMMGG0\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8082/api/employees/apply-for-leave"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "commutation": 1,
    "leave_type": 2,
    "leave_details_type": 3,
    "leave_details_specify": "Medical leave for treatment",
    "from_date": "2023-10-01",
    "to_date": "2023-10-10",
    "login_token": "OBGWDJ8DN05N4RRMMGG0"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-employees-apply-for-leave">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;status&quot;: null,
    &quot;message&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-employees-apply-for-leave" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-employees-apply-for-leave"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-employees-apply-for-leave"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-employees-apply-for-leave" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-employees-apply-for-leave">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-employees-apply-for-leave" data-method="POST"
      data-path="api/employees/apply-for-leave"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-employees-apply-for-leave', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-employees-apply-for-leave"
                    onclick="tryItOut('POSTapi-employees-apply-for-leave');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-employees-apply-for-leave"
                    onclick="cancelTryOut('POSTapi-employees-apply-for-leave');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-employees-apply-for-leave"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/employees/apply-for-leave</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-employees-apply-for-leave"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-employees-apply-for-leave"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>file_attachment</code></b>&nbsp;&nbsp;
<small>file</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="file" style="display: none"
                              name="file_attachment"                data-endpoint="POSTapi-employees-apply-for-leave"
               value=""
               data-component="body">
    <br>
<p>An optional file attachment for the leave request, such as a medical certificate. only image file formats are allowed. Must be a file.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>commutation</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="commutation"                data-endpoint="POSTapi-employees-apply-for-leave"
               value="1"
               data-component="body">
    <br>
<p>The type of commutation for the leave request. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>leave_type</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="leave_type"                data-endpoint="POSTapi-employees-apply-for-leave"
               value="2"
               data-component="body">
    <br>
<p>The type of leave being requested. Example: <code>2</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>leave_details_type</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="leave_details_type"                data-endpoint="POSTapi-employees-apply-for-leave"
               value="3"
               data-component="body">
    <br>
<p>The specific type of leave details, if applicable. Example: <code>3</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>leave_details_specify</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="leave_details_specify"                data-endpoint="POSTapi-employees-apply-for-leave"
               value="Medical leave for treatment"
               data-component="body">
    <br>
<p>Additional details about the leave, if applicable. Must not be greater than 255 characters. Example: <code>Medical leave for treatment</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>from_date</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="from_date"                data-endpoint="POSTapi-employees-apply-for-leave"
               value="2023-10-01"
               data-component="body">
    <br>
<p>The start date of the leave. Must be a valid date. Example: <code>2023-10-01</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>to_date</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="to_date"                data-endpoint="POSTapi-employees-apply-for-leave"
               value="2023-10-10"
               data-component="body">
    <br>
<p>The end date of the leave. Must be a valid date. Must be a date after or equal to <code>from_date</code>. Example: <code>2023-10-10</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>login_token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="login_token"                data-endpoint="POSTapi-employees-apply-for-leave"
               value="OBGWDJ8DN05N4RRMMGG0"
               data-component="body">
    <br>
<p>The login token of the user making the request. Example: <code>OBGWDJ8DN05N4RRMMGG0</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>account_type</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="account_type"                data-endpoint="POSTapi-employees-apply-for-leave"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>user_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_id"                data-endpoint="POSTapi-employees-apply-for-leave"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="employee_id"                data-endpoint="POSTapi-employees-apply-for-leave"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
        </form>

                    <h2 id="employee-leave-requests-POSTapi-employees-get-leave-requests-lists">Get Leave Requests Lists</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>This endpoint is to retrieve lists of leave requests of specific employee or all employees. Only HR can access this endpoint</p>

<span id="example-requests-POSTapi-employees-get-leave-requests-lists">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8082/api/employees/get-leave-requests-lists" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"target_employee_id\": 1,
    \"application_status\": 1,
    \"q\": \"John Doe\",
    \"page\": 1,
    \"limit\": 10,
    \"login_token\": \"OBGWDJ8DN05N4RRMMGG0\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8082/api/employees/get-leave-requests-lists"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "target_employee_id": 1,
    "application_status": 1,
    "q": "John Doe",
    "page": 1,
    "limit": 10,
    "login_token": "OBGWDJ8DN05N4RRMMGG0"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-employees-get-leave-requests-lists">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: [],
    &quot;has_next&quot;: false,
    &quot;status&quot;: null,
    &quot;message&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-employees-get-leave-requests-lists" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-employees-get-leave-requests-lists"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-employees-get-leave-requests-lists"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-employees-get-leave-requests-lists" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-employees-get-leave-requests-lists">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-employees-get-leave-requests-lists" data-method="POST"
      data-path="api/employees/get-leave-requests-lists"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-employees-get-leave-requests-lists', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-employees-get-leave-requests-lists"
                    onclick="tryItOut('POSTapi-employees-get-leave-requests-lists');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-employees-get-leave-requests-lists"
                    onclick="cancelTryOut('POSTapi-employees-get-leave-requests-lists');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-employees-get-leave-requests-lists"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/employees/get-leave-requests-lists</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-employees-get-leave-requests-lists"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-employees-get-leave-requests-lists"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>target_employee_id</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="target_employee_id"                data-endpoint="POSTapi-employees-get-leave-requests-lists"
               value="1"
               data-component="body">
    <br>
<p>The ID of the employee whose leave requests are being fetched. If not provided, all the requests lists will return. The <code>id</code> of an existing record in the employees_personal_info table. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>application_status</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="application_status"                data-endpoint="POSTapi-employees-get-leave-requests-lists"
               value="1"
               data-component="body">
    <br>
<p>Filter leave requests by application status. If not provided, all statuses will be included. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>q</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="q"                data-endpoint="POSTapi-employees-get-leave-requests-lists"
               value="John Doe"
               data-component="body">
    <br>
<p>Search query to filter leave requests by employee name or other criteria. Must not be greater than 255 characters. Example: <code>John Doe</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="page"                data-endpoint="POSTapi-employees-get-leave-requests-lists"
               value="1"
               data-component="body">
    <br>
<p>The page number for pagination. Defaults to 1. Must be at least 1. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>limit</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="limit"                data-endpoint="POSTapi-employees-get-leave-requests-lists"
               value="10"
               data-component="body">
    <br>
<p>The number of leave requests to return per page. Defaults to 10, maximum is 200. Must be at least 1. Must not be greater than 200. Example: <code>10</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>login_token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="login_token"                data-endpoint="POSTapi-employees-get-leave-requests-lists"
               value="OBGWDJ8DN05N4RRMMGG0"
               data-component="body">
    <br>
<p>The login token of the user making the request. Example: <code>OBGWDJ8DN05N4RRMMGG0</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>account_type</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="account_type"                data-endpoint="POSTapi-employees-get-leave-requests-lists"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>user_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_id"                data-endpoint="POSTapi-employees-get-leave-requests-lists"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="employee_id"                data-endpoint="POSTapi-employees-get-leave-requests-lists"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
        </form>

                    <h2 id="employee-leave-requests-POSTapi-employees-get-leave-requests-details">Get Leave Request Details</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>This endpoint is to retrieve the details of the leave request</p>

<span id="example-requests-POSTapi-employees-get-leave-requests-details">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8082/api/employees/get-leave-requests-details" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"leave_request_id\": 1,
    \"login_token\": \"OBGWDJ8DN05N4RRMMGG0\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8082/api/employees/get-leave-requests-details"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "leave_request_id": 1,
    "login_token": "OBGWDJ8DN05N4RRMMGG0"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-employees-get-leave-requests-details">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: [],
    &quot;is_owner_flg&quot;: false,
    &quot;status&quot;: null,
    &quot;message&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-employees-get-leave-requests-details" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-employees-get-leave-requests-details"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-employees-get-leave-requests-details"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-employees-get-leave-requests-details" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-employees-get-leave-requests-details">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-employees-get-leave-requests-details" data-method="POST"
      data-path="api/employees/get-leave-requests-details"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-employees-get-leave-requests-details', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-employees-get-leave-requests-details"
                    onclick="tryItOut('POSTapi-employees-get-leave-requests-details');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-employees-get-leave-requests-details"
                    onclick="cancelTryOut('POSTapi-employees-get-leave-requests-details');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-employees-get-leave-requests-details"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/employees/get-leave-requests-details</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-employees-get-leave-requests-details"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-employees-get-leave-requests-details"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>leave_request_id</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="leave_request_id"                data-endpoint="POSTapi-employees-get-leave-requests-details"
               value="1"
               data-component="body">
    <br>
<p>The ID of the leave request to retrieve details for. When the request is made by an non-admin account, and requestor is not the owner of the leave request, error will be thrown. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>login_token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="login_token"                data-endpoint="POSTapi-employees-get-leave-requests-details"
               value="OBGWDJ8DN05N4RRMMGG0"
               data-component="body">
    <br>
<p>The login token of the user making the request. Example: <code>OBGWDJ8DN05N4RRMMGG0</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>account_type</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="account_type"                data-endpoint="POSTapi-employees-get-leave-requests-details"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>user_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_id"                data-endpoint="POSTapi-employees-get-leave-requests-details"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="employee_id"                data-endpoint="POSTapi-employees-get-leave-requests-details"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
        </form>

                    <h2 id="employee-leave-requests-POSTapi-employees-get-leaves-summary-report">Get Leaves Summary Report</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>This endpoint is to retrieve the leaves report summary of the employee(s)</p>

<span id="example-requests-POSTapi-employees-get-leaves-summary-report">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8082/api/employees/get-leaves-summary-report" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"target_employee_id\": 1,
    \"q\": \"John Doe\",
    \"page\": 1,
    \"limit\": 10,
    \"login_token\": \"OBGWDJ8DN05N4RRMMGG0\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8082/api/employees/get-leaves-summary-report"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "target_employee_id": 1,
    "q": "John Doe",
    "page": 1,
    "limit": 10,
    "login_token": "OBGWDJ8DN05N4RRMMGG0"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-employees-get-leaves-summary-report">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: [],
    &quot;has_next&quot;: false,
    &quot;is_owner_flg&quot;: false,
    &quot;status&quot;: null,
    &quot;message&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-employees-get-leaves-summary-report" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-employees-get-leaves-summary-report"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-employees-get-leaves-summary-report"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-employees-get-leaves-summary-report" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-employees-get-leaves-summary-report">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-employees-get-leaves-summary-report" data-method="POST"
      data-path="api/employees/get-leaves-summary-report"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-employees-get-leaves-summary-report', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-employees-get-leaves-summary-report"
                    onclick="tryItOut('POSTapi-employees-get-leaves-summary-report');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-employees-get-leaves-summary-report"
                    onclick="cancelTryOut('POSTapi-employees-get-leaves-summary-report');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-employees-get-leaves-summary-report"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/employees/get-leaves-summary-report</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-employees-get-leaves-summary-report"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-employees-get-leaves-summary-report"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>target_employee_id</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="target_employee_id"                data-endpoint="POSTapi-employees-get-leaves-summary-report"
               value="1"
               data-component="body">
    <br>
<p>The ID of the employee for whom to retrieve the leave summary. If not provided and the requestor is an admin, all employees' summaries will be returned. If provided, the requestor must be an admin or the employee themselves. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>q</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="q"                data-endpoint="POSTapi-employees-get-leaves-summary-report"
               value="John Doe"
               data-component="body">
    <br>
<p>Search query to filter by employee name. Must not be greater than 255 characters. Example: <code>John Doe</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="page"                data-endpoint="POSTapi-employees-get-leaves-summary-report"
               value="1"
               data-component="body">
    <br>
<p>The page number for pagination. Defaults to 1. Must be at least 1. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>limit</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="limit"                data-endpoint="POSTapi-employees-get-leaves-summary-report"
               value="10"
               data-component="body">
    <br>
<p>The number of leave summary to return per page. Defaults to 10, maximum is 200. Must be at least 1. Must not be greater than 200. Example: <code>10</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>login_token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="login_token"                data-endpoint="POSTapi-employees-get-leaves-summary-report"
               value="OBGWDJ8DN05N4RRMMGG0"
               data-component="body">
    <br>
<p>The login token of the user making the request. Example: <code>OBGWDJ8DN05N4RRMMGG0</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>account_type</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="account_type"                data-endpoint="POSTapi-employees-get-leaves-summary-report"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>user_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_id"                data-endpoint="POSTapi-employees-get-leaves-summary-report"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="employee_id"                data-endpoint="POSTapi-employees-get-leaves-summary-report"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
        </form>

                    <h2 id="employee-leave-requests-POSTapi-employees-get-my-leaves">Get My Leave Requests</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>This endpoint is to retrieve lists of the leave requests of the employee. only them can access this api.</p>

<span id="example-requests-POSTapi-employees-get-my-leaves">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8082/api/employees/get-my-leaves" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"application_status\": 1,
    \"q\": \"John Doe\",
    \"page\": 1,
    \"limit\": 10,
    \"login_token\": \"OBGWDJ8DN05N4RRMMGG0\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8082/api/employees/get-my-leaves"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "application_status": 1,
    "q": "John Doe",
    "page": 1,
    "limit": 10,
    "login_token": "OBGWDJ8DN05N4RRMMGG0"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-employees-get-my-leaves">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: [],
    &quot;has_next&quot;: false,
    &quot;status&quot;: null,
    &quot;message&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-employees-get-my-leaves" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-employees-get-my-leaves"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-employees-get-my-leaves"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-employees-get-my-leaves" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-employees-get-my-leaves">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-employees-get-my-leaves" data-method="POST"
      data-path="api/employees/get-my-leaves"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-employees-get-my-leaves', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-employees-get-my-leaves"
                    onclick="tryItOut('POSTapi-employees-get-my-leaves');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-employees-get-my-leaves"
                    onclick="cancelTryOut('POSTapi-employees-get-my-leaves');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-employees-get-my-leaves"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/employees/get-my-leaves</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-employees-get-my-leaves"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-employees-get-my-leaves"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>application_status</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="application_status"                data-endpoint="POSTapi-employees-get-my-leaves"
               value="1"
               data-component="body">
    <br>
<p>Filter leave requests by application status. If not provided, all statuses will be included. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>q</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="q"                data-endpoint="POSTapi-employees-get-my-leaves"
               value="John Doe"
               data-component="body">
    <br>
<p>Search query to filter leave requests by employee name or other criteria. Must not be greater than 255 characters. Example: <code>John Doe</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="page"                data-endpoint="POSTapi-employees-get-my-leaves"
               value="1"
               data-component="body">
    <br>
<p>The page number for pagination. Defaults to 1. Must be at least 1. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>limit</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="limit"                data-endpoint="POSTapi-employees-get-my-leaves"
               value="10"
               data-component="body">
    <br>
<p>The number of leave requests to return per page. Defaults to 10, maximum is 200. Must be at least 1. Must not be greater than 200. Example: <code>10</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>login_token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="login_token"                data-endpoint="POSTapi-employees-get-my-leaves"
               value="OBGWDJ8DN05N4RRMMGG0"
               data-component="body">
    <br>
<p>The login token of the user making the request. Example: <code>OBGWDJ8DN05N4RRMMGG0</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>account_type</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="account_type"                data-endpoint="POSTapi-employees-get-my-leaves"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>user_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_id"                data-endpoint="POSTapi-employees-get-my-leaves"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="employee_id"                data-endpoint="POSTapi-employees-get-my-leaves"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
        </form>

                    <h2 id="employee-leave-requests-POSTapi-employees-cancel-leave-request">Cancel Leave Request</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>This endpoint allows the employee to cancel their leave request.</p>

<span id="example-requests-POSTapi-employees-cancel-leave-request">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8082/api/employees/cancel-leave-request" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"leave_request_id\": 123,
    \"login_token\": \"OBGWDJ8DN05N4RRMMGG0\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8082/api/employees/cancel-leave-request"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "leave_request_id": 123,
    "login_token": "OBGWDJ8DN05N4RRMMGG0"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-employees-cancel-leave-request">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;status&quot;: null,
    &quot;message&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-employees-cancel-leave-request" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-employees-cancel-leave-request"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-employees-cancel-leave-request"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-employees-cancel-leave-request" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-employees-cancel-leave-request">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-employees-cancel-leave-request" data-method="POST"
      data-path="api/employees/cancel-leave-request"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-employees-cancel-leave-request', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-employees-cancel-leave-request"
                    onclick="tryItOut('POSTapi-employees-cancel-leave-request');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-employees-cancel-leave-request"
                    onclick="cancelTryOut('POSTapi-employees-cancel-leave-request');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-employees-cancel-leave-request"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/employees/cancel-leave-request</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-employees-cancel-leave-request"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-employees-cancel-leave-request"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>leave_request_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="leave_request_id"                data-endpoint="POSTapi-employees-cancel-leave-request"
               value="123"
               data-component="body">
    <br>
<p>The ID of the leave request to be canceled. Example: <code>123</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>login_token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="login_token"                data-endpoint="POSTapi-employees-cancel-leave-request"
               value="OBGWDJ8DN05N4RRMMGG0"
               data-component="body">
    <br>
<p>The login token of the user making the request. Example: <code>OBGWDJ8DN05N4RRMMGG0</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>account_type</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="account_type"                data-endpoint="POSTapi-employees-cancel-leave-request"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>user_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_id"                data-endpoint="POSTapi-employees-cancel-leave-request"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="employee_id"                data-endpoint="POSTapi-employees-cancel-leave-request"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
        </form>

                    <h2 id="employee-leave-requests-POSTapi-employees-update-leave-request-status">Update leave request status</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>this endpoint allows the HR, Department Head, or City Admin/MAYOR to approve or decline a leave request.</p>

<span id="example-requests-POSTapi-employees-update-leave-request-status">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8082/api/employees/update-leave-request-status" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"leave_request_id\": 1,
    \"approve_type\": 1,
    \"decline_reason\": \"Insufficient leave balance.\",
    \"login_token\": \"OBGWDJ8DN05N4RRMMGG0\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8082/api/employees/update-leave-request-status"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "leave_request_id": 1,
    "approve_type": 1,
    "decline_reason": "Insufficient leave balance.",
    "login_token": "OBGWDJ8DN05N4RRMMGG0"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-employees-update-leave-request-status">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;status&quot;: null,
    &quot;message&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-employees-update-leave-request-status" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-employees-update-leave-request-status"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-employees-update-leave-request-status"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-employees-update-leave-request-status" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-employees-update-leave-request-status">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-employees-update-leave-request-status" data-method="POST"
      data-path="api/employees/update-leave-request-status"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-employees-update-leave-request-status', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-employees-update-leave-request-status"
                    onclick="tryItOut('POSTapi-employees-update-leave-request-status');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-employees-update-leave-request-status"
                    onclick="cancelTryOut('POSTapi-employees-update-leave-request-status');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-employees-update-leave-request-status"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/employees/update-leave-request-status</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-employees-update-leave-request-status"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-employees-update-leave-request-status"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>leave_request_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="leave_request_id"                data-endpoint="POSTapi-employees-update-leave-request-status"
               value="1"
               data-component="body">
    <br>
<p>The ID of the leave request to update. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>approve_type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="approve_type"                data-endpoint="POSTapi-employees-update-leave-request-status"
               value="1"
               data-component="body">
    <br>
<p>The type of approval: 0 for decline, 1 for approve. Example: <code>1</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>0</code></li> <li><code>1</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>decline_reason</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="decline_reason"                data-endpoint="POSTapi-employees-update-leave-request-status"
               value="Insufficient leave balance."
               data-component="body">
    <br>
<p>The reason for declining the leave request, if applicable. Must not be greater than 255 characters. Example: <code>Insufficient leave balance.</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>login_token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="login_token"                data-endpoint="POSTapi-employees-update-leave-request-status"
               value="OBGWDJ8DN05N4RRMMGG0"
               data-component="body">
    <br>
<p>The login token of the user making the request. Example: <code>OBGWDJ8DN05N4RRMMGG0</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>account_type</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="account_type"                data-endpoint="POSTapi-employees-update-leave-request-status"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>user_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_id"                data-endpoint="POSTapi-employees-update-leave-request-status"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="employee_id"                data-endpoint="POSTapi-employees-update-leave-request-status"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
        </form>

                <h1 id="employees">Employees</h1>

    

                                <h2 id="employees-POSTapi-employees-get-employee-details">Get Employee Details</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>This endpoint is to retrieve the details of the employee</p>

<span id="example-requests-POSTapi-employees-get-employee-details">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8082/api/employees/get-employee-details" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"target_employee_id\": 1,
    \"login_token\": \"OBGWDJ8DN05N4RRMMGG0\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8082/api/employees/get-employee-details"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "target_employee_id": 1,
    "login_token": "OBGWDJ8DN05N4RRMMGG0"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-employees-get-employee-details">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: [],
    &quot;is_owner_flg&quot;: false,
    &quot;status&quot;: null,
    &quot;message&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-employees-get-employee-details" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-employees-get-employee-details"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-employees-get-employee-details"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-employees-get-employee-details" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-employees-get-employee-details">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-employees-get-employee-details" data-method="POST"
      data-path="api/employees/get-employee-details"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-employees-get-employee-details', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-employees-get-employee-details"
                    onclick="tryItOut('POSTapi-employees-get-employee-details');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-employees-get-employee-details"
                    onclick="cancelTryOut('POSTapi-employees-get-employee-details');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-employees-get-employee-details"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/employees/get-employee-details</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-employees-get-employee-details"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-employees-get-employee-details"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>target_employee_id</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="target_employee_id"                data-endpoint="POSTapi-employees-get-employee-details"
               value="1"
               data-component="body">
    <br>
<p>The ID of the employee to retrieve details for. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>login_token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="login_token"                data-endpoint="POSTapi-employees-get-employee-details"
               value="OBGWDJ8DN05N4RRMMGG0"
               data-component="body">
    <br>
<p>The login token of the user making the request. Example: <code>OBGWDJ8DN05N4RRMMGG0</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>account_type</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="account_type"                data-endpoint="POSTapi-employees-get-employee-details"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>user_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_id"                data-endpoint="POSTapi-employees-get-employee-details"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="employee_id"                data-endpoint="POSTapi-employees-get-employee-details"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
        </form>

                    <h2 id="employees-POSTapi-employees-delete-other-files">Delete Employee Other Files</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>This endpoint allows to delete other files of the employee. If the requestor is non-admin, make sure that they are the owner of the target file</p>

<span id="example-requests-POSTapi-employees-delete-other-files">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8082/api/employees/delete-other-files" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"target_file_id\": 1,
    \"login_token\": \"OBGWDJ8DN05N4RRMMGG0\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8082/api/employees/delete-other-files"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "target_file_id": 1,
    "login_token": "OBGWDJ8DN05N4RRMMGG0"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-employees-delete-other-files">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;status&quot;: null,
    &quot;message&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-employees-delete-other-files" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-employees-delete-other-files"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-employees-delete-other-files"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-employees-delete-other-files" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-employees-delete-other-files">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-employees-delete-other-files" data-method="POST"
      data-path="api/employees/delete-other-files"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-employees-delete-other-files', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-employees-delete-other-files"
                    onclick="tryItOut('POSTapi-employees-delete-other-files');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-employees-delete-other-files"
                    onclick="cancelTryOut('POSTapi-employees-delete-other-files');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-employees-delete-other-files"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/employees/delete-other-files</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-employees-delete-other-files"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-employees-delete-other-files"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>target_file_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="target_file_id"                data-endpoint="POSTapi-employees-delete-other-files"
               value="1"
               data-component="body">
    <br>
<p>The ID of the file to be deleted. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>login_token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="login_token"                data-endpoint="POSTapi-employees-delete-other-files"
               value="OBGWDJ8DN05N4RRMMGG0"
               data-component="body">
    <br>
<p>The login token of the user making the request. Example: <code>OBGWDJ8DN05N4RRMMGG0</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>account_type</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="account_type"                data-endpoint="POSTapi-employees-delete-other-files"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>user_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_id"                data-endpoint="POSTapi-employees-delete-other-files"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="employee_id"                data-endpoint="POSTapi-employees-delete-other-files"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
        </form>

                    <h2 id="employees-POSTapi-employees-get-employees-lists">Get Employees Lists</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>This endpoint returns the lists of employees. Only HR can access this endpoint.</p>

<span id="example-requests-POSTapi-employees-get-employees-lists">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8082/api/employees/get-employees-lists" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"q\": \"John Doe\",
    \"page\": 1,
    \"limit\": 10,
    \"login_token\": \"OBGWDJ8DN05N4RRMMGG0\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8082/api/employees/get-employees-lists"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "q": "John Doe",
    "page": 1,
    "limit": 10,
    "login_token": "OBGWDJ8DN05N4RRMMGG0"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-employees-get-employees-lists">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: [],
    &quot;has_next&quot;: false,
    &quot;status&quot;: null,
    &quot;message&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-employees-get-employees-lists" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-employees-get-employees-lists"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-employees-get-employees-lists"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-employees-get-employees-lists" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-employees-get-employees-lists">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-employees-get-employees-lists" data-method="POST"
      data-path="api/employees/get-employees-lists"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-employees-get-employees-lists', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-employees-get-employees-lists"
                    onclick="tryItOut('POSTapi-employees-get-employees-lists');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-employees-get-employees-lists"
                    onclick="cancelTryOut('POSTapi-employees-get-employees-lists');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-employees-get-employees-lists"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/employees/get-employees-lists</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-employees-get-employees-lists"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-employees-get-employees-lists"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>q</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="q"                data-endpoint="POSTapi-employees-get-employees-lists"
               value="John Doe"
               data-component="body">
    <br>
<p>Search query to filter by employee name. Must not be greater than 255 characters. Example: <code>John Doe</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="page"                data-endpoint="POSTapi-employees-get-employees-lists"
               value="1"
               data-component="body">
    <br>
<p>The page number for pagination. Defaults to 1. Must be at least 1. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>limit</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="limit"                data-endpoint="POSTapi-employees-get-employees-lists"
               value="10"
               data-component="body">
    <br>
<p>The number of leave requests to return per page. Defaults to 10, maximum is 200. Must be at least 1. Must not be greater than 200. Example: <code>10</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>login_token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="login_token"                data-endpoint="POSTapi-employees-get-employees-lists"
               value="OBGWDJ8DN05N4RRMMGG0"
               data-component="body">
    <br>
<p>The login token of the user making the request. Example: <code>OBGWDJ8DN05N4RRMMGG0</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>account_type</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="account_type"                data-endpoint="POSTapi-employees-get-employees-lists"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>user_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_id"                data-endpoint="POSTapi-employees-get-employees-lists"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="employee_id"                data-endpoint="POSTapi-employees-get-employees-lists"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
        </form>

                <h1 id="endpoints">Endpoints</h1>

    

                                <h2 id="endpoints-POSTapi-files-message_upload">POST api/files/message_upload</h2>

<p>
</p>



<span id="example-requests-POSTapi-files-message_upload">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8082/api/files/message_upload" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8082/api/files/message_upload"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-files-message_upload">
</span>
<span id="execution-results-POSTapi-files-message_upload" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-files-message_upload"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-files-message_upload"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-files-message_upload" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-files-message_upload">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-files-message_upload" data-method="POST"
      data-path="api/files/message_upload"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-files-message_upload', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-files-message_upload"
                    onclick="tryItOut('POSTapi-files-message_upload');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-files-message_upload"
                    onclick="cancelTryOut('POSTapi-files-message_upload');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-files-message_upload"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/files/message_upload</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-files-message_upload"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-files-message_upload"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTapi-employees-add-employee">Handle the incoming request.</h2>

<p>
</p>



<span id="example-requests-POSTapi-employees-add-employee">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8082/api/employees/add-employee" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8082/api/employees/add-employee"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-employees-add-employee">
</span>
<span id="execution-results-POSTapi-employees-add-employee" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-employees-add-employee"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-employees-add-employee"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-employees-add-employee" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-employees-add-employee">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-employees-add-employee" data-method="POST"
      data-path="api/employees/add-employee"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-employees-add-employee', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-employees-add-employee"
                    onclick="tryItOut('POSTapi-employees-add-employee');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-employees-add-employee"
                    onclick="cancelTryOut('POSTapi-employees-add-employee');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-employees-add-employee"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/employees/add-employee</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-employees-add-employee"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-employees-add-employee"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTapi-employees-generate-account">Handle the incoming request.</h2>

<p>
</p>



<span id="example-requests-POSTapi-employees-generate-account">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8082/api/employees/generate-account" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8082/api/employees/generate-account"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-employees-generate-account">
</span>
<span id="execution-results-POSTapi-employees-generate-account" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-employees-generate-account"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-employees-generate-account"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-employees-generate-account" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-employees-generate-account">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-employees-generate-account" data-method="POST"
      data-path="api/employees/generate-account"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-employees-generate-account', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-employees-generate-account"
                    onclick="tryItOut('POSTapi-employees-generate-account');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-employees-generate-account"
                    onclick="cancelTryOut('POSTapi-employees-generate-account');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-employees-generate-account"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/employees/generate-account</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-employees-generate-account"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-employees-generate-account"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTapi-employees-update-employee-details">Handle the incoming request.</h2>

<p>
</p>



<span id="example-requests-POSTapi-employees-update-employee-details">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8082/api/employees/update-employee-details" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8082/api/employees/update-employee-details"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-employees-update-employee-details">
</span>
<span id="execution-results-POSTapi-employees-update-employee-details" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-employees-update-employee-details"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-employees-update-employee-details"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-employees-update-employee-details" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-employees-update-employee-details">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-employees-update-employee-details" data-method="POST"
      data-path="api/employees/update-employee-details"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-employees-update-employee-details', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-employees-update-employee-details"
                    onclick="tryItOut('POSTapi-employees-update-employee-details');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-employees-update-employee-details"
                    onclick="cancelTryOut('POSTapi-employees-update-employee-details');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-employees-update-employee-details"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/employees/update-employee-details</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-employees-update-employee-details"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-employees-update-employee-details"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTapi-employees-get-basic-info">Handle the incoming request.</h2>

<p>
</p>



<span id="example-requests-POSTapi-employees-get-basic-info">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8082/api/employees/get-basic-info" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8082/api/employees/get-basic-info"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-employees-get-basic-info">
</span>
<span id="execution-results-POSTapi-employees-get-basic-info" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-employees-get-basic-info"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-employees-get-basic-info"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-employees-get-basic-info" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-employees-get-basic-info">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-employees-get-basic-info" data-method="POST"
      data-path="api/employees/get-basic-info"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-employees-get-basic-info', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-employees-get-basic-info"
                    onclick="tryItOut('POSTapi-employees-get-basic-info');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-employees-get-basic-info"
                    onclick="cancelTryOut('POSTapi-employees-get-basic-info');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-employees-get-basic-info"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/employees/get-basic-info</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-employees-get-basic-info"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-employees-get-basic-info"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                <h1 id="users">Users</h1>

    

                                <h2 id="users-POSTapi-users-get-user-details">Get User Details</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>This endpoint is to retrieve the user details to use for profile settings.</p>

<span id="example-requests-POSTapi-users-get-user-details">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8082/api/users/get-user-details" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"login_token\": \"architecto\",
    \"account_type\": 16,
    \"user_id\": 16,
    \"employee_id\": 16
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8082/api/users/get-user-details"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "login_token": "architecto",
    "account_type": 16,
    "user_id": 16,
    "employee_id": 16
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-users-get-user-details">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: [],
    &quot;status&quot;: null,
    &quot;message&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-users-get-user-details" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-users-get-user-details"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-users-get-user-details"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-users-get-user-details" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-users-get-user-details">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-users-get-user-details" data-method="POST"
      data-path="api/users/get-user-details"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-users-get-user-details', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-users-get-user-details"
                    onclick="tryItOut('POSTapi-users-get-user-details');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-users-get-user-details"
                    onclick="cancelTryOut('POSTapi-users-get-user-details');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-users-get-user-details"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/users/get-user-details</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-users-get-user-details"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-users-get-user-details"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>login_token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="login_token"                data-endpoint="POSTapi-users-get-user-details"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>account_type</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="account_type"                data-endpoint="POSTapi-users-get-user-details"
               value="16"
               data-component="body">
    <br>
<p>Example: <code>16</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>user_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_id"                data-endpoint="POSTapi-users-get-user-details"
               value="16"
               data-component="body">
    <br>
<p>Example: <code>16</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="employee_id"                data-endpoint="POSTapi-users-get-user-details"
               value="16"
               data-component="body">
    <br>
<p>Example: <code>16</code></p>
        </div>
        </form>

                    <h2 id="users-POSTapi-users-update-user-details">Update User Details</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>This endpoint is to update the user details settings.</p>

<span id="example-requests-POSTapi-users-update-user-details">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8082/api/users/update-user-details" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"email\": \"johndoe@mail.com\",
    \"password\": \"P@ssw0rd123\",
    \"confirm_password\": \"P@ssw0rd123\",
    \"user_account_type\": 1,
    \"login_token\": \"OBGWDJ8DN05N4RRMMGG0\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8082/api/users/update-user-details"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "email": "johndoe@mail.com",
    "password": "P@ssw0rd123",
    "confirm_password": "P@ssw0rd123",
    "user_account_type": 1,
    "login_token": "OBGWDJ8DN05N4RRMMGG0"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-users-update-user-details">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;status&quot;: null,
    &quot;message&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-users-update-user-details" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-users-update-user-details"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-users-update-user-details"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-users-update-user-details" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-users-update-user-details">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-users-update-user-details" data-method="POST"
      data-path="api/users/update-user-details"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-users-update-user-details', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-users-update-user-details"
                    onclick="tryItOut('POSTapi-users-update-user-details');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-users-update-user-details"
                    onclick="cancelTryOut('POSTapi-users-update-user-details');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-users-update-user-details"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/users/update-user-details</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-users-update-user-details"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-users-update-user-details"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-users-update-user-details"
               value="johndoe@mail.com"
               data-component="body">
    <br>
<p>The email address of the user. Must be a valid email address. Example: <code>johndoe@mail.com</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="POSTapi-users-update-user-details"
               value="P@ssw0rd123"
               data-component="body">
    <br>
<p>The new password for the user. If not provided, the password will not be changed. Must be at least 6 characters. Example: <code>P@ssw0rd123</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>confirm_password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="confirm_password"                data-endpoint="POSTapi-users-update-user-details"
               value="P@ssw0rd123"
               data-component="body">
    <br>
<p>Confirmation of the new password. Must match the password field. The value and <code>password</code> must match. Must be at least 6 characters. Example: <code>P@ssw0rd123</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>user_account_type</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_account_type"                data-endpoint="POSTapi-users-update-user-details"
               value="1"
               data-component="body">
    <br>
<p>The account type of the user. Example: <code>1</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>1</code></li> <li><code>2</code></li> <li><code>4</code></li> <li><code>3</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>login_token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="login_token"                data-endpoint="POSTapi-users-update-user-details"
               value="OBGWDJ8DN05N4RRMMGG0"
               data-component="body">
    <br>
<p>The login token of the user making the request. Example: <code>OBGWDJ8DN05N4RRMMGG0</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>account_type</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="account_type"                data-endpoint="POSTapi-users-update-user-details"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>user_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_id"                data-endpoint="POSTapi-users-update-user-details"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="employee_id"                data-endpoint="POSTapi-users-update-user-details"
               value=""
               data-component="body">
    <br>
<p>Not required. please ignore this field.</p>
        </div>
        </form>

            

        
    </div>
    <div class="dark-box">
                    <div class="lang-selector">
                                                        <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                                        <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                            </div>
            </div>
</div>
</body>
</html>
