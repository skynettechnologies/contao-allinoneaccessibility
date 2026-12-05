
(function () {
    "use strict";

    var domain = window.location.origin;
    var apiUrl = "https://ada.skynettechnologies.us/api/widget-settings";

    // Widget configuration
    var color = "#420083";
    var position = "bottom_right";
    var icon_type = "aioa-icon-type-1";
    var icon_size = "aioa-medium-icon";
    var licensekey = "";

    // Prevent duplicate widget initialization
    if (document.getElementById("aioa-adawidget")) {
        return;
    }

    // Prepare API request
    var postData = new URLSearchParams();
    postData.append("website_url", domain);

    fetch(apiUrl, {
        method: "POST",
        body: postData
    })
    .then(function (response) {
        if (!response.ok) {
            throw new Error("API request failed. Status: " + response.status);
        }

        return response.json();
    })
    .then(function (apiResponse) {

        console.log("ADA Full API Response:", apiResponse);

        // Default to non-EU
        var no_required_eu = "1";

        if (
            apiResponse &&
            apiResponse.website_data &&
            apiResponse.website_data.no_required_eu !== undefined &&
            apiResponse.website_data.no_required_eu !== null
        ) {
            no_required_eu = String(
                apiResponse.website_data.no_required_eu
            );
        }

        console.log("ADA no_required_eu:", no_required_eu);

        // Prevent duplicate loading
        if (document.getElementById("aioa-adawidget")) {
            return;
        }

        var scriptEle = document.createElement("script");

        scriptEle.id = "aioa-adawidget";
        scriptEle.async = true;

        if (no_required_eu === "0") {

            // EU widget script
            scriptEle.src =
                "https://eu.skynettechnologies.com/accessibility/js/all-in-one-accessibility-js-widget-minify.js" +
                "?colorcode=" + encodeURIComponent(color) +
                "&token=" + encodeURIComponent(licensekey) +
                "&position=" + encodeURIComponent(position);

        } else {

            // NON-EU widget script
            scriptEle.src =
                "https://www.skynettechnologies.com/accessibility/js/all-in-one-accessibility-js-widget-minify.js" +
                "?colorcode=" + encodeURIComponent(color) +
                "&token=" + encodeURIComponent(licensekey) +
                "&position=" + encodeURIComponent(
                    position + "." + icon_type + "." + icon_size
                );
        }

        // Append widget script after DOM is ready
        function loadWidget() {
            if (!document.body) {
                document.addEventListener("DOMContentLoaded", loadWidget, {
                    once: true
                });
                return;
            }

            if (!document.getElementById("aioa-adawidget")) {
                document.body.appendChild(scriptEle);
                console.log("ADA widget script loaded:", scriptEle.src);
            }
        }

        loadWidget();

    })
    .catch(function (error) {
        console.error("ADA Widget API Error:", error);
    });

})();
