<div class="col-lg-4">
    <h4><i class="fa fa-gear"></i> <span data-i18n="mdm_status.title"></span><a data-toggle="tab" title="MDM Status" class="btn btn-xs pull-right" href="#mdm_status-tab" aria-expanded="false"><i class="fa fa-arrow-right"></i></a></h4>
    <table id="mdm_status-data" class="table"></table>
</div>

<script>
$(document).on('appReady', function(){
    // Get mdm_status data
    $.getJSON( appUrl + '/module/mdm_status/get_data/' + serialNumber, function( data ) {
        var tableHtml = [];

        // Check if we have data
        if( data.length == 0 ){
            tableHtml.push(
                '<tbody><tr><th>' +
                i18n.t('mdm_status.enrolled_in_mdm') +
                '</th><td>' +
                i18n.t('no') +
                '</td></tr></tbody>'
            );
        } else {

            $.each(data, function(index, item){

                if (item.mdm_enrolled == "Yes"){
                    item.mdm_enrolled = '<span class="label label-warning">'+i18n.t('yes')+" - "+i18n.t('mdm_status.not_uamdm')+'</span>';
                } else if (item.mdm_enrolled == "Yes (User Approved)"){
                    item.mdm_enrolled = '<span class="label label-success">'+i18n.t('yes')+'</span>';
                } else {
                    item.mdm_enrolled = '<span class="label label-danger">'+i18n.t('no')+'</span>'
                }

                if (item.mdm_enrolled_via_dep == "Yes"){
                    item.mdm_enrolled_via_dep = '<span class="label label-success">'+i18n.t('yes')+'</span>';
                } else {
                    item.mdm_enrolled_via_dep = '<span class="label label-danger">'+i18n.t('no')+'</span>'
                }

                tableHtml.push(
                    '<tbody>' +
                        '<tr><th>' + i18n.t('mdm_status.enrolled_in_mdm') + '</th><td>' + item.mdm_enrolled + '</td></tr>' +
                        '<tr><th>' + i18n.t('mdm_status.mdm_enrolled_via_dep') + '</th><td>' + item.mdm_enrolled_via_dep + '</td></tr>' +
                        '<tr><th>' + i18n.t('mdm_status.mdm_server_url') + '</th><td>' + $('<div>').text(item.mdm_server_url || '').html() + '</td></tr>' +
                    '</tbody>'
                );
            });
        }

        $('#mdm_status-data').html(tableHtml.join(''));
    });
});
</script>
