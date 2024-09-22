$(document).on('keyup','#incentive_tds_percent',function(){
    let incentive_tds_percent = $(this).val();
    let total_commission_amount = $('#total_commission_amount').val();
    if(incentive_tds_percent>100)
    {
        get_warning_alert_msg('Invalid TDS Amount');
        $(this).val('');
        $('#net_incentive_amount').val(total_commission_amount);
    }
    else
    {
        const tds_amount = (total_commission_amount * incentive_tds_percent)/100;
        const net_commission_amount = total_commission_amount - tds_amount;
        $('#net_incentive_amount').val(net_commission_amount);
    }
})