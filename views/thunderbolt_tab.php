<div id="lister" style="font-size: large; float: right;">
    <a href="/show/listing/thunderbolt/thunderbolt" title="List">
        <i class="btn btn-default tab-btn fa fa-list-alt"></i>
    </a>
</div>
<h2><i class="fa fa-bolt"></i> <span data-i18n="thunderbolt.thunderbolt"></span></h2>

<div id="thunderbolt-msg" data-i18n="listing.loading" class="col-lg-12 text-center"></div>
<div id="thunderbolt-content"></div>

<script>
$(document).on('appReady', function(){
    $.getJSON(appUrl + '/module/thunderbolt/get_data/' + serialNumber, function(data){
        
        // Check if we have data
        if( data == "" || ! data){
            $('#thunderbolt-msg').text(i18n.t('thunderbolt.nothunderbolt'));
        } else {

            // Hide
            $('#thunderbolt-msg').text('');
            $('#thunderbolt-count-view').removeClass('hide');
            var esc = function(value) {
                return $('<div>').text(value == null ? '' : String(value)).html();
            };
        
            // Set count of thunderbolt devices
            $('#thunderbolt-cnt').text(data.length);
            
            // Sort data array to show connected devices first
            data.sort(function(a, b) {
                return b.connected - a.connected;
            });
            
            var skipThese = ['id','name'];
            var tabHtml = [];
            $.each(data, function(i,d){

                // Generate rows from data
                var rows = ''
                for (var prop in d){
                    // Skip skipThese
                    if(skipThese.indexOf(prop) == -1){
                        if (d[prop] == null || d[prop] == ""){
                            // Do nothing for the nulls to blank them

                        } else if(prop == 'connected' && d[prop] == 1){
                            rows = rows + '<tr><th>'+esc(i18n.t('thunderbolt.'+prop))+'</th><td><span class="label label-success">'+esc(i18n.t('yes'))+'</span></td></tr>';

                        } else if(prop == 'connected' && d[prop] == 0){
                            rows = rows + '<tr><th>'+esc(i18n.t('thunderbolt.'+prop))+'</th><td><span class="label label-danger">'+esc(i18n.t('no'))+'</span></td></tr>';

                        } else if(prop == 'timestamp' && d[prop] > 0){
                            var date = new Date(d[prop] * 1000);
                            rows = rows + '<tr><th>'+esc(i18n.t('thunderbolt.'+prop))+'</th><td><span title="'+esc(date)+'">'+esc(moment(date).fromNow())+'</td></tr>';

                        } else {
                            rows = rows + '<tr><th>'+esc(i18n.t('thunderbolt.'+prop))+'</th><td>'+esc(d[prop])+'</td></tr>';
                        }
                    }
                }
                tabHtml.push(
                    '<h4><i class="fa fa-bolt"></i> ' + esc(d.name) + '</h4>' +
                    '<div style="max-width:390px;">' +
                        '<table class="table table-striped table-condensed">' +
                            '<tbody>' + rows + '</tbody>' +
                        '</table>' +
                    '</div>'
                );
            })

            $('#thunderbolt-content').html(tabHtml.join(''));
        }
    });
});
</script>
