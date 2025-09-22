export function loadData(url, callback) {
    $('#pulse-loading').show();
    const csrfToken = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        url: url,
        type: "GET",
        headers: {
            'X-CSRF-TOKEN': csrfToken
        },
        data: "",
        success: function (data) {
            if (callback && typeof callback === "function") {
                callback(data);
            }
            $('#pulse-loading').hide();
        },
    });
}
export function submitFormText(name, linkPost, callback) {
    $(document).on("submit", `form[name="${name}"]`, function (e) {
        $('#pulse-loading').show();
        $('.pesan-form').hide();
        $('.btn-in-form').hide();
        const csrfToken = $('meta[name="csrf-token"]').attr('content');
        if (!csrfToken) {
            console.error("CSRF token is missing. Ensure it is added as a meta tag.");
            return false;
        }

        console.log("Submitting form:", name);
        e.preventDefault(); // Prevent default form submission

        $(".loader").show(); // Show loader
        let hasBeenProcessed = false;

        $.ajax({
            type: "POST",
            headers: {
                "X-CSRF-TOKEN": csrfToken,
            },
            url: linkPost,
            data: $(this).serialize(),
            beforeSend: function () {
                if (!hasBeenProcessed) {
                    hasBeenProcessed = true;
                    return true;
                } else {
                    console.warn("Duplicate form submission prevented.");
                    return false;
                }
            },
            success: function (result) {
                if (typeof callback === "function") {
                    callback(result);
                }
                $('.pesan-form').show().html(`<p class="text-slate-800">Berhasil</p>`);;
                $('#pulse-loading').hide();
                // $('.btn-in-form').show();
                setTimeout(function(){
                    $('.modal-panel').hide();
                }, 1000);
                
            },
            error: function (xhr, status, error) {
                $('.btn-in-form').show();
                try {
                    // Parsing error JSON response
                    const response = JSON.parse(xhr.responseText);
                    const errors = response.errors;
                    let errorHtml = "";

                    if (errors) {
                        for (const field in errors) {
                            if (errors.hasOwnProperty(field)) {
                                errorHtml += `<p class="text-slate-800">${errors[field][0]}</p>`;
                            }
                        }
                    } else {
                        errorHtml = `<p class="text-slate-800">${response.message || "An unexpected error occurred."}</p>`;
                    }
                    $('.pesan-form').show().html(errorHtml);
                } catch (e) {
                    $('.pesan-form').show().html(`<p class="text-slate-800">Unable to process the error response.</p>`);
                }
            },
            complete: function () {
                $('#pulse-loading').hide();
                $('.btn-in-form').show();
            },
        });

        return false;
    });
}
export function submitFormPutText(name, linkPost, callback) {
    $(document).on("submit", `form[name="${name}"]`, function (e) {
        $('#pulse-loading').show();
        $('.pesan-form').hide();
        $('.btn-in-form').hide();
        const csrfToken = $('meta[name="csrf-token"]').attr('content');
        if (!csrfToken) {
            console.error("CSRF token is missing. Ensure it is added as a meta tag.");
            return false;
        }

        console.log("Submitting form:", name);
        e.preventDefault(); // Prevent default form submission

        $(".loader").show(); // Show loader
        let hasBeenProcessed = false;
        let id = $(this).find('input[name="id"]').val();
        $.ajax({
            type: "PUT",
            headers: {
                "X-CSRF-TOKEN": csrfToken,
            },
            url: linkPost + '/' + id,
            data: $(this).serialize(),
            beforeSend: function () {
                if (!hasBeenProcessed) {
                    hasBeenProcessed = true;
                    return true;
                } else {
                    console.warn("Duplicate form submission prevented.");
                    return false;
                }
            },
            success: function (result) {
                if (typeof callback === "function") {
                    callback(result);
                }
                $('.pesan-form').show().html("Berhasil di update");;
                $('#pulse-loading').hide();
                // $('.btn-in-form').show();
                setTimeout(function(){
                    $('.modal-panel').hide();
                }, 1000);
                
            },
            error: function (xhr, status, error) {
                $('.btn-in-form').show();
                try {
                    // Parsing error JSON response
                    const response = JSON.parse(xhr.responseText);
                    const errors = response.errors;
                    let errorHtml = "";

                    if (errors) {
                        for (const field in errors) {
                            if (errors.hasOwnProperty(field)) {
                                errorHtml += `<p class="text-slate-800">${errors[field][0]}</p>`;
                            }
                        }
                    } else {
                        errorHtml = `<p class="text-slate-800">${response.message || "An unexpected error occurred."}</p>`;
                    }
                    $('.pesan-form').show().html(errorHtml);
                } catch (e) {
                    $('.pesan-form').show().html(`<p class="text-slate-800">Unable to process the error response.</p>`);
                }
            },
            complete: function () {
                $('#pulse-loading').hide();
                $('.btn-in-form').show();
            },
        });

        return false;
    });
}
