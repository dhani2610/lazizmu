import { dashboardDonasiValue } from "../modul/url";
import { loadData } from "../modul/ajax";

$(document).on("DOMContentLoaded", function () {
    loadTabDonasi();
});
$(document).on("click", ".tab-donasi", function () {
    let kategoriId = $(this).data("kategori");
    let url = dashboardDonasiValue + '/' + kategoriId;
    loadData(url, function(data){
        $('.tab-donasi-value').html(data);
    });

});
function loadTabDonasi(){
    loadData(dashboardDonasiValue, function(data){
        $('.tab-donasi-value').html(data);
    });
}
