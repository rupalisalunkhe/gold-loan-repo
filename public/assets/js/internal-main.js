//curent updated code after all changes :
$(document).ready(function () {
    $(document).ajaxStart(function () {
       document.getElementById("global-loader").style.display = "";
    });
    $(document).ajaxStop(function () {
        document.getElementById("global-loader").style.display = "none";
    });
    
    $.each($(".date-range-picker"), function () {
        $(this).daterangepicker({
            opens: 'right',
            ranges: {
                Today: [moment(), moment()],
                Yesterday: [
                    moment().subtract(1, "days"),
                    moment().subtract(1, "days"),
                ],
                "Last 7 Days": [moment().subtract(6, "days"), moment()],
                "Last 30 Days": [moment().subtract(30, "days"), moment()],
                "This Month": [moment().startOf("month"), moment().endOf("month")],
                "Last Month": [
                    moment().subtract(1, "month").startOf("month"),
                    moment().subtract(1, "month").endOf("month"),
                ],
            },
            startDate: "06/01/2025",
            endDate: moment(),
        },
            function (start, end, label) {
                $("#date-min").val(start.format("YYYY-MM-DD"));
                $("#date-max").val(end.format("YYYY-MM-DD"));
                if (typeof dateRangeFunction == "function") {
                    dateRangeFunction();
                }
                //console.log('New date range selected: ' + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD') + ' (predefined range: ' + label + ')');
            }
        );
        if ($(this).attr("data-start-date").length != 0)
            $(this)
                .data("daterangepicker")
                .setStartDate(moment($(this).attr("data-start-date"), "YYYY-MM-DD"));
        if ($(this).attr("data-end-date").length != 0)
            $(this)
                .data("daterangepicker")
                .setEndDate(moment($(this).attr("data-end-date"), "YYYY-MM-DD"));
    });

    $(".show_hide_filter").on("click", function (e) {
        $("#filter_row").toggle();
        $(".show_hide_filter").toggle();
    });

    $("#shipping_pincode").on('change', function () {
        var pincode = $(this).val();
        if (pincode === "") {
            $('#shipping_city, #shipping_state').val('');
        } else {
            $.ajax({
                type: 'POST',
                url: window.Laravel.getCityStateUrl,
                data: {
                    _token: window.Laravel.csrfToken,
                    pincode: pincode
                },
                success: function (response) {
                    if (response && response.city && response.state) {
                        $('#shipping_city').val(response.city);
                        $('#shipping_state').val(response.state);
                    } else {
                        $('#shipping_city, #shipping_state').val('');
                    }
                },
                error: function () {
                    $('#shipping_city, #shipping_state').val('');
                }
            });
        }
    });
    $(".bulk-cancel-order-button").on("click", function (event) {
        event.preventDefault();

        if (!confirm("Are you sure?")) return;

        var order_ids = [];
        $("input.multiple_checkboxes:checked").each(function () {
            order_ids.push($(this).val());
        });

        $.ajax({
            type: 'POST',
            url: window.Laravel.bulkOrderCancel,
            data: {
                _token: window.Laravel.csrfToken,
                order_ids: order_ids,
            },
            success: function (data) {
                if (data.success) {
                    alert_float(data.success,'success','2000');  
                } else if (data.error) {
                    alert_float(data.error); // Replace with toast or alert_float if defined
                }
            },
            error: function (xhr) {
                alert_float("Something went wrong!");
            }
        });
    });

    $(".single-ship").on("click", function (e) {
        var order_id = $(this).attr("data-order-id");
        $.ajax({
            url: window.Laravel.getDeliveryInfo,
            type: "POST",
            datatype: "JSON",
             data: {
                _token: window.Laravel.csrfToken,
                order_id: order_id,
            },
            cache: false,
            success: function (data) {
                $("#show_information").html(data);
            },
        });
    });

    $(".bulk-ship-button").on("click", function (e) {
        $.ajax({
            url: window.Laravel.getBulkShipCouriers,
            type: "POST",
            dataType: "html", 
             data: {
                _token: window.Laravel.csrfToken,
            },
            cache: false,
            success: function (data) {
                $("#show_information").html(data);
            },
            error: function (xhr) {
                console.log("Error:", xhr.responseText);
            }
        });
    });

    $(".bulk-pickup-button").on("click", function (event) {
        event.preventDefault();
        var shipping_ids = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function () {
            shipping_ids.push($(this).val());
        });
        $.ajax({
            url: window.Laravel.bulkShipmentPickup,
            type: "POST",
            data: {
                _token: window.Laravel.csrfToken,
                shipping_ids: shipping_ids,
            },
            cache: false,
            success: function (data) {
                if (data.success) location.reload();
                else if (data.error) alert_float(data.error);
            },
        });
    });

    $(".bulk-cancel-button").on("click", function (event) {
        event.preventDefault();
        if (!confirm("Are you sure?")) return;

        var shipping_ids = [];
        $("input.multiple_checkboxes:checked").each(function () {
            shipping_ids.push($(this).val());
        });

        if (shipping_ids.length === 0) {
            alert_float("Please select at least one shipment.");
            return;
        }

        $.ajax({
            url: window.Laravel.bulkShipmentCancel,
            type: "POST",
            data: {
                _token: window.Laravel.csrfToken,
                shipping_ids: shipping_ids,
            },
            success: function (data) {
                if (data.success) {
                    alert_float(data.success,'success','2000');  
                } else if (data.error) {
                    alert_float(data.error);
                }
            },
            error: function (xhr) {
                alert_float("Something went wrong: " + xhr.responseText);
            }
        });
    });

    $(".generate-label-button").on("click", function (event) {
        event.preventDefault();

        var shipping_ids = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function () {
            shipping_ids.push($(this).val());
        });

        $.ajax({
            url: window.Laravel.bulkShipmentLabel,
            type: "POST",
            data: {
                _token: window.Laravel.csrfToken,
                shipping_ids: shipping_ids,
            },
            cache: false,
            success: function (data) {
                if (data.success) window.open(data.success, "_blank");
                else if (data.error) alert_float(data.error);
            },
        });
    });

    $(".generate-invoice-button").on("click", function (event) {
        event.preventDefault();
        var shipping_ids = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function () {
            shipping_ids.push($(this).val());
        });

        $.ajax({
            url:  window.Laravel.bulkShipmentInvoice,
            type: "POST",
            data: {
                _token: window.Laravel.csrfToken,
                shipping_ids: shipping_ids,
            },
            cache: false,
            success: function (data) {
                if (data.success) window.open(data.success, "_blank");
                else if (data.error) alert_float(data.error);
            },
        });
    });

    $("#pricing_calculator_form").on("submit", function (event) {
        event.preventDefault();
        $.ajax({
            url:  window.Laravel.getTariffDetails,
            type: "POST",
            data: $(this).serialize(),
            success: function (data) {
                if (data.success) {
                    var price_list = data.success;
                    var content = "";

                    for (var i = 0; i < price_list.length; i++) {
                        content += "<tr>";
                        content += "<td>" + (i + 1) + "</td>";
                        content += "<td>" + price_list[i].name + "</td>";
                        content += "<td>" + price_list[i].edd + "</td>";
                        content += "<td>" + price_list[i].courier_charges + "</td>";
                        content += "<td>" + price_list[i].cod_charges + "</td>";
                        content += "<td>" + price_list[i].total_price + "</td>";
                        content += "</tr>";
                    }

                    $("#calculated_price").show();
                    $("#calculated_price tbody").html(content);
                } else if (data.error) {
                    alert_float(data.error);
                }
            },
            error: function (xhr) {
                let response = JSON.parse(xhr.responseText);
                if (response.errors) {
                    let message='';
                    Object.values(response.errors).forEach(function (messages) {
                        messages.forEach(function (msg) {
                            message += msg + "<br>"; // new line in normal JS alert
                        });
                    });
                    if(message){
                        alert_float(message);
                    }
                } else if (response.message) {
                    alert_float(response.message);
                } else {
                    alert_float("Something went wrong!");
                }
            }
        });
    });

    $("#select_all_checkboxes").click(function () {
        if (this.checked) {
            $(".multiple_checkboxes").each(function () {
                $(this).prop("checked", true).trigger("change");
            });
        } else {
            $(".multiple_checkboxes").each(function () {
                $(this).prop("checked", false).trigger("change");
            });
        }
    });

    $(".multiple_checkboxes").change(function () {
        var selected_chkbx = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function () {
            selected_chkbx.push($(this).val());
        });

        if (selected_chkbx.length > 0) {
            $(".multiple_select_count").html(selected_chkbx.length);
            $(".action_row_selected").show();
            $(".action_row_default").hide();
        } else {
            $(".action_row_selected").hide();
            $(".action_row_default").show();
        }
    });

    $("#select_all_checkboxes").change(function () {
        var selected_chkbx = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function () {
            selected_chkbx.push($(this).val());
        });

        if (selected_chkbx.length > 0) {
            $(".multiple_select_count").html(selected_chkbx.length);
            $(".action_row_selected").show();
            $(".action_row_default").hide();
        } else {
            $(".action_row_selected").hide();
            $(".action_row_default").show();
        }
    });

    $(".show_ndr_history").on("click", function (e) {
        e.preventDefault();
        var ndr_id = $(this).data("ndr-id"); 
        $.ajax({
            url: window.Laravel.getNdrInfo,
            type: "POST",
            data: {
                _token: window.Laravel.csrfToken,
                ndr_id: ndr_id,
            },
            success: function (data) {
                if (data.success) {
                    $("#show_information").html(data.success);
                } else if (data.error) {
                    alert_float(data.error); 
                }
            }
        });
    });

    $(".wallet-btn").on("click", function (e) {
        e.preventDefault();
        $.ajax({
            url: window.appConfig.walletPopupUrl,
            type: "POST",
            data: {
                _token: window.appConfig.csrfToken,
            },
            success: function (data) {
                if (data.success) {
                    $("#show_information").html(data.success);
                } else if (data.error) {
                    alert_float(data.error); 
                }
            },
            error: function (xhr) {
                console.error("Error:", xhr.responseText);
            }
        });
    });

    $("input[name='instant_amount']").on("change", function () {
        var recharge_amount = $(this).val();  
        $("#recharge_wallet_amount").val(recharge_amount);
    });

    $(".recharge_wallet_button").on("click", function (e) {
        e.preventDefault();
        var gateway = $('input[name="recharge_option"]:checked').val();
        if(gateway=='cashfree')
            payment_cashfree_recharge();
        else if(gateway=='payu')
            payment_payu_recharge();
    });
});

function payment_cashfree_recharge() {
    var amount = $('#recharge_wallet_amount').val();
    $(".recharge_wallet_button").html('Processing...');
    $.ajax({
        url: window.appConfig.createCashFreePayment,
        type: "POST",
        data: {
            _token: window.appConfig.csrfToken,
            amount: amount,
            payment_mode: $("input[name='recharge_option']:checked").val(),
        },
        success: function (data) {
            if (data.error) {
                $(".recharge_wallet_button").html('Recharge');
                alert_float(data.error);
            }
            if (data.success) {
                $(".recharge_wallet_button").prop("disabled", true) 
                const cashfree = new Cashfree({
                    mode: data.success.env // or "production"
                });
                const paymentSessionId = data.success.payment_session_id; 
                const paymentOrderId = data.success.order_id; 
                cashfree.checkout({
                    paymentSessionId: paymentSessionId,
                    redirectTarget: "_modal"
                })
                .then(function(result) {
                    if (result.error) {
                        $(".recharge_wallet_button").prop("disabled", false);
                        $(".recharge_wallet_button").html('Recharge');
                        alert_float("Payment failed: " + result.error.message);
                    } else {
                        fetch(window.appConfig.verifyPayment,{
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": window.appConfig.csrfToken,
                            },
                            body: JSON.stringify({
                                session_id: paymentSessionId,
                                order_id: paymentOrderId
                            })
                        })
                        .then(res => res.json())
                        .then(data => {
                            $(".recharge_wallet_button").prop("disabled", true) 
                            alert_float(data.message, 'success', 500);
                        });
                    }
                })
                .catch(function(err) {
                    alert_float("Something went wrong. Please try again.");
                });
            }
        }
    });
}

function payment_payu_recharge() {
    var amount = $('#recharge_wallet_amount').val();
    $(".recharge_wallet_button").html('Processing...');
    $.ajax({
        url: window.appConfig.createPayuPayment,
        type: "POST",
        data: {
            _token: window.appConfig.csrfToken,
            amount: amount,
            payment_mode: $("input[name='recharge_option']:checked").val(),
        },
        success: function (data) {
            if (data.error) {
                $(".recharge_wallet_button").html('Recharge');
                alert_float(data.error);
            }
            if (data.success) {
                $(".recharge_wallet_button").prop("disabled", true) 
                $("#show_information").html(data.success);
            }
            else{
                alert_float("Something went wrong. Please try again.");
            }
        }
    });
}

function acceptWeightSeller(shipment_ids = false) {
    if (!shipment_ids) return false;
    $.ajax({
        url: window.Laravel.acceptWeight,  
        type: "POST",
        data: {
            ids: shipment_ids,
            _token: window.Laravel.csrfToken,
        },
        success: function(response) {
            if (response.success) {
                alert_float(response.success,'success','2000');  
            } else if (response.error) {
                alert_float(response.error);
            }
        },
        error: function(xhr) {
            alert_float("Something went wrong!");
        }
    });
}

function alert_float(message, type = 'danger', reload='', timeout = 10000) {
    const toastEl = document.getElementById('errorToast');
    if (!toastEl) return;

    // Insert message body
    toastEl.querySelector('.toast-body').innerHTML = message;
    toastEl.querySelector('.toast-body').style.color = type=='success'?'#28a745':'#fff';; 
    toastEl.querySelector('.toast-body').style.backgroundColor = type=='success'?'#27a1434d':'#fd7972';
    toastEl.querySelector('.me-auto').innerHTML = type=='success'?'&nbsp;Success':'&nbsp;Error';

    const header = toastEl.querySelector('.toast-header');

    // Reset header classes
    header.className = 'toast-header text-white';

    // Reset toast background classes
    toastEl.classList.remove(
        'bg-success-transparent',
        'bg-danger-transparent',
        'bg-warning-transparent',
        'bg-info-transparent'
    );

    // Apply new classes based on type
    switch (type) {
        case 'success':
            header.classList.add('bg-success');
            toastEl.classList.add('bg-success-transparent');
            break;
        case 'warning':
            header.classList.add('bg-warning');
            toastEl.classList.add('bg-warning-transparent');
            break;
        case 'info':
            header.classList.add('bg-info');
            toastEl.classList.add('bg-info-transparent');
            break;
        default: 
            header.classList.add('bg-danger');
            toastEl.classList.add('bg-danger-transparent');
    }
    // Show toast
    const toast = new bootstrap.Toast(toastEl, { autohide: Boolean(timeout), delay: timeout });
    toast.show();
    if(reload)
    {
        setTimeout(function () {
            location.reload();
        },reload);
    }
}
// new code end here
// Generate float alert
$(document).ready(function () {
    let active = $(".searchByAwb.active");
    if (active.length) {
        $("#search_for").val(active.data("url"));
        $("#AwbSearch").attr("action", active.data("action"));
    }
});
$(document).ready(function() {
    $(".searchByAwb").on('click', function(e) {
        e.preventDefault(); // stop default anchor behavior

        let url = $(this).data("url");
        let action = $(this).data("action");
        let form = document.getElementById("AwbSearch");

        $('#search_for').val(url);
        form.action = action;
        form.submit();
    });
});


