import { submitFormText } from "../modul/ajax";
import { dashboardDonateProses } from "../modul/url";

submitFormText('form_donate', dashboardDonateProses, function(data){
    if(data.status == true){
        console.log(data);
        window.location.href = '../donate-confirmasi/' + data.slug + '/' + data.transaksi_id;
    } else {
        const response = data.errors;
        let messageVal = '';
        Object.keys(response).forEach(field => {
            messageVal += `${field}: ${response[field].join(', ')} <br/>`;
        });
        $('.alert-message').html(messageVal);
    }
});