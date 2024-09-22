<!DOCTYPE html>
<html lang="en">
<!-- BEGIN HEAD -->
<style>
 body
 {
	font-size:14px;
    
 }
 table
 {
    width:100%;
 }
</style>

<head>
	<meta charset="utf-8" />
	<title>{{website_setting()->title}} || @yield('title')</title>
</head>

<!-- END HEAD -->

<body>
	<table class="table" style=" width:100%;">
        <tbody>
            <tr>
                <td width="40%">
                    <div class="logo-sec">
                        <img src="{{ url(global_pharmacy_image())}}" styl style="height: 70px; width: auto; margin-top: 5px;">
                    </div>
                </td>
                <td width="20%" align="center">
                    
                </td>
                <td  width="40%">
                    <div class="logo-sec" style="float:right;">
                        <div class="logo-sec">
                            <img src="@yield('qr_code_path')"  style="height: 70px; width: auto; margin-top: 5px;">
                        </div>
                        <?php if(global_hospital_address()){?>
                        <!--<img src="{{ url(global_hospital_address())}}"  style="height: 70px; width: auto; margin-top: 5px;">-->
                        <?php }?>
                    </div>
                </td>
            </tr>
            <tr>
                <td width="55%"><strong> License No: {{@website_setting()->license_no}}</strong><strong style="font-size:20px; margin-left: 110px">@yield('headerTitle')</strong></td>
                <td width="10%"></td>
                <td width="35%"><strong style="float:right;">GSTN No: {{@website_setting()->gst_no}}</strong></td>
            </tr>
        </tbody>
    </table>
	@yield('body_container')
</body>

</html>