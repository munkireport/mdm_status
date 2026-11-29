<div id="mdm_status-tab"></div>
<h2 data-i18n="mdm_status.title"></h2>

<div id="mdm_status-msg" data-i18n="listing.loading" class="col-lg-12 text-center"></div>
<div id="mdm_status-content"></div>

<script>
$(document).on('appReady', function(){
    var esc = function(s) {
        return $('<div>').text(s == null ? '' : String(s)).html();
    };
    var showMdmUnknownBadge = function() {
        $('#mdm-status-cnt')
            .text('?')
            .removeClass('alert-success alert-warning alert-danger alert-info')
            .addClass('alert-warning')
            .removeAttr('data-mr-badge-pending data-mr-badge-from-tab')
            
            .css('display', '');
    };

    $.getJSON(appUrl + '/module/mdm_status/get_tab_data/' + serialNumber, function(data){
        // Cache jQuery selector
        const $mdmStatusCnt = $('#mdm-status-cnt');

        // Check if we have data
        if (!data || !Array.isArray(data) || data.length == 0){
            $('#mdm_status-msg').text(i18n.t('no_data'));
            $mdmStatusCnt
                .text('No')
                .removeClass('alert-success alert-warning alert-danger alert-info')
                .addClass('alert-danger')
                .removeAttr('data-mr-badge-pending')
                .attr('data-mr-badge-from-tab', '1')
                .css('display', '');
        } else {
            // Hide loading message
            $('#mdm_status-msg').text('');
            var mdmStatusHtml = [];

            // Show-menu badge matches tab mdm_enrolled label colors
            $mdmStatusCnt.removeClass('alert-success alert-warning alert-danger alert-info')
                .removeAttr('data-mr-badge-pending');
            if (data[0].mdm_enrolled === "Yes (User Approved)") {
                $mdmStatusCnt.text('Enrolled').addClass('alert-success');
            } else if (data[0].mdm_enrolled === "Yes") {
                $mdmStatusCnt.text('Enrolled').addClass('alert-warning');
            } else {
                $mdmStatusCnt.text('No').addClass('alert-danger');
            }
            $mdmStatusCnt.attr('data-mr-badge-from-tab', '1').css('display', '');

            // var skipThese = [];
            $.each(data, function(i,d){

                // Generate rows from data
                var rows = ''
                for (var prop in d){
                    if ((d[prop] == '' || d[prop] == null) && d[prop] !== 0) {
                       // Do nothing for empty values to blank them
                    }
                    else if((prop == 'is_user_enrollment') && (d[prop] == 1 || d[prop] == "Yes")){
                       rows = rows + '<tr><th>'+esc(i18n.t('mdm_status.'+prop))+'</th><td><span class="label label-warning">'+esc(i18n.t('yes'))+'</span></td></tr>';
                    }
                    else if((prop == 'is_user_enrollment') && (d[prop] == 0 || d[prop] == "No")){
                       rows = rows + '<tr><th>'+esc(i18n.t('mdm_status.'+prop))+'</th><td><span class="label label-success">'+esc(i18n.t('no'))+'</span></td></tr>';
                    }

                    else if((prop == 'is_supervised' || prop == 'denies_activation_lock' || prop == 'activation_lock_manageable' || prop == 'is_user_approved' || prop == 'mdm_enrolled_via_dep') && (d[prop] == 1 || d[prop] == "Yes")){
                       rows = rows + '<tr><th>'+esc(i18n.t('mdm_status.'+prop))+'</th><td><span class="label label-success">'+esc(i18n.t('yes'))+'</span></td></tr>';
                    }
                    else if((prop == 'is_supervised' || prop == 'denies_activation_lock' || prop == 'activation_lock_manageable' || prop == 'is_user_approved' || prop == 'mdm_enrolled_via_dep') && (d[prop] == 0 || d[prop] == "No")){
                       rows = rows + '<tr><th>'+esc(i18n.t('mdm_status.'+prop))+'</th><td><span class="label label-danger">'+esc(i18n.t('no'))+'</span></td></tr>';
                    }

                    else if(prop == 'mdm_enrolled' && d[prop] == "Yes"){
                       rows = rows + '<tr><th>'+esc(i18n.t('mdm_status.'+prop))+'</th><td><span class="label label-warning">'+esc(i18n.t('yes'))+" - "+esc(i18n.t('mdm_status.not_uamdm'))+'</span></td></tr>';
                    }
                    else if(prop == 'mdm_enrolled' && d[prop] == "Yes (User Approved)"){
                       rows = rows + '<tr><th>'+esc(i18n.t('mdm_status.'+prop))+'</th><td><span class="label label-success">'+esc(i18n.t('yes'))+'</span></td></tr>';
                    }
                    else if(prop == 'mdm_enrolled' && d[prop] == "No"){
                       rows = rows + '<tr><th>'+esc(i18n.t('mdm_status.'+prop))+'</th><td><span class="label label-danger">'+esc(i18n.t('no'))+'</span></td></tr>';
                    }

                    else if((prop == 'last_mdm_kickstart' || prop == 'last_software_update_kickstart') && d[prop] > 0){
                       var date = new Date(d[prop] * 1000);
                       rows = rows + '<tr><th>'+esc(i18n.t('mdm_status.'+prop))+'</th><td><span title="'+esc(moment(date).fromNow())+'">'+esc(moment(date).format('llll'))+'</span></td></tr>';
                    }

                    else {
                        rows = rows + '<tr><th>'+esc(i18n.t('mdm_status.'+prop))+'</th><td>'+esc(d[prop])+'</td></tr>';
                    }
                }
                mdmStatusHtml.push(
                    '<div class="table-responsive" style="max-width:750px;">' +
                        '<table class="table table-striped table-condensed"><tbody>' + rows + '</tbody></table>' +
                    '</div>'
                );
            })

            $('#mdm_status-content').html(mdmStatusHtml.join(''));
        }
    }).fail(function() {
        $('#mdm_status-msg').text(i18n.t('error.loading'));
        showMdmUnknownBadge();
    });
});
</script>
