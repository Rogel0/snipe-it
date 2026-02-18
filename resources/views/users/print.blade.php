<!doctype html>
<html lang="en">


<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Assigned to {{ $show_user->present()->fullName() }}</title>
    <style>
        body {
            font-family: "Arial, Helvetica", sans-serif;
			background: color: red;
           
        }
        table.inventory {
            border: solid #000;
            border-width: 1px 1px 1px 1px;
            width: 100%;
			
			
        }

        @page {
            size: auto;
			
			padding-bottom: 10mm;
        }
        table.inventory th, table.inventory td {
            border: solid #000;
            border-width: 0 1px 1px 0;
            
            font-size: 15px;
			
			
			
        }


        .print-logo {
            max-height: 0px;
			
        }

	
		
		
	

    </style>
</head>
<body>


<img src="{{asset('img/jcg.png')}}" alt="header" width="1100px">  
        
       

<br>

<h4 align="center">Property Issuance Assigned to {{ $show_user->present()->fullName() }}</h4>

@php
    $cost = 0;
@endphp

@if ($assets->count() > 0)
    @php
        $counter = 1;
    @endphp
	
	
    <table class="inventory">
        <thead>
        <tr>
            <th colspan="13">{{ trans('general.assets') }}</th>
        </tr>
        </thead>
        <thead>
            <tr>
                <th style="width: 1.5%;"></th>
                <th style="width: 10%;">Asset Tag</th>
                
                <th style="width: 8%;">Category</th>
                <th style="width: 15%;">Model</th>
				<th style="width: 30%;">Description</th>
				
                <th style="width: 15%;">Serial</th>
				<th style="width: 8%;">Purchase Date</th>
				<th style="width: 5%;">Purchase Cost</th>
                <th style="width: 15%;">Checked Out</th>
				
				
            </tr>
        </thead>

    @foreach ($assets as $asset)

        <tr>
            <td>{{ $counter }}</td>
            <td>{{ $asset->asset_tag }}</td>
           

            <td>{{ $asset->model->category->name }}</td>
            <td>{{ $asset->model->name }}</td>
			<td>{{ $asset->_snipeit_processor_8 }}  {{ $asset->_snipeit_memoryram_5 }}  {{ $asset->_snipeit_storage_6 }} 
                {{ $asset->_snipeit_description_13 }}  {{ $asset->_snipeit_descriptions_13 }} 
                {{ $asset->_snipeit_operating_system_9 }}  {{ $asset->_snipeit_microsoft_office_10 }}</td>
            
		
            <td>{{ $asset->serial }}</td>
			<td>{{ $asset->purchase_date}}</td>
			<td>{{ $asset->purchase_cost }}</td>
			<td>{{ $asset->last_checkout }}</td>
        </tr>
            @php
            $cost = $cost + $asset->purchase_cost;
                $counter++
            @endphp
    @endforeach
    </table>
@endif







@if ($licenses->count() > 0)
    <br><br>
    <table class="inventory">
        <thead>
        <tr>
            <th colspan="8">{{ trans('License') }}</th>
        </tr>
        </thead>
        <thead>
            <tr>
                <th style="width: 1.5%;"></th>
				 <th style="width: 10%;">Category</th>
                <th style="width: 20%;">Name</th>
                <th style="width: 20%;">Product Key</th>
				 <th style="width: 10%;">Purchase Date</th>
				  <th style="width: 10%;">Purchase Cost</th>
                <th style="width: 10%;">Checked Out</th>
				
				
            </tr>
        </thead>
        @php
        $lcounter = 1;
        @endphp

        @foreach ($licenses as $license)

            <tr>
                <td>{{ $lcounter }}</td>
				<td>{{ $license->category->name }}</td>
                <td>{{ $license->name }}</td>
                <td>
                    @can('viewKeys', $license)
                        {{ $license->serial }}
                    @else
                        ------------
                    @endcan
                </td>
		       <td>{{ $license->purchase_date }}</td>
				 <td>{{ $license->purchase_cost }}</td>
				 <td>{{  $license->assetlog->first()->created_at }}</td>
				 
            </tr>
            @php
            $cost = $cost + $license->purchase_cost;
                $lcounter++
            @endphp
        @endforeach
    </table>
@endif


@if ($accessories->count() > 0)
    <br><br>
    <table class="inventory">
        <thead>
        <tr>
            <th colspan="7">{{ trans('general.accessories') }}</th>
        </tr>
        </thead>
        <thead>
            <tr>
                <th style="width: 1.5%;"></th>
				 <th style="width: 10%;">Category</th>
                <th style="width: 30%;">Name</th>
				<th style="width: 20%;">Manufacturer</th>
               
				<th style="width: 20%;">Purchase Date</th>
				<th style="width: 10%;">Purchase Cost</th>
                <th style="width: 30%;">Checked Out</th>
            </tr>
        </thead>
        @php
            $acounter = 1;
        @endphp

        @foreach ($accessories as $accessory)
 
            <tr>
                <td>{{ $acounter }}</td>
                <td>{{ $accessory->category->name }}</td>
				<td>{{ $accessory->name }} </td>
				
				<td>{{ $accessory->manufacturer->name }}</td>
                
				 <td>{{ $accessory->purchase_date }}</td>
				 <td>{{ $accessory->purchase_cost }}</td>
                <td>{{  $accessory->assetlog->first()->created_at }}</td>
            </tr>
            @php
            $cost = $cost + $accessory->purchase_cost;
                $acounter++
            @endphp
        @endforeach
    </table>
@endif

@if ($consumables->count() > 0)
    <br><br>
    <table class="inventory" >
        <thead>
        <tr>
            <th colspan="7">{{ trans('general.consumables') }}</th>
        </tr>
        </thead>
        <thead>
        <tr>
            <th style="width: 1.5%;"></th>
			<th style="width: 20%;">Category</th>
            <th style="width: 10%;">Name</th>
			<th style="width: 20%;">Manufacturer</th>
            
			<th style="width: 20%;">Purchase Date</th>
			<th style="width: 20%;">Purchase Cost</th>
            <th style="width: 30%;">Checked Out</th>
        </tr>
        </thead>
        @php
            $ccounter = 1;
        @endphp

        @foreach ($consumables as $consumable)

            <tr>
                <td>{{ $ccounter }}</td>
				<td>{{ $consumable->category->name }}</td>
                <td>{{ ($consumable->manufacturer) ? $consumable->manufacturer->name : '' }}  {{ $consumable->name }} {{ $consumable->model_number }}</td>
				<td>{{ $consumable->manufacturer->name }}</td>
                
				<td>{{ $consumable->purchase_date }}</td>
				<td>{{ $consumable->purchase_cost }}</td>
                <td>{{ $consumable->assetlog->first()->created_at }}</td>
            </tr>
            @php
                $ccounter++
            @endphp
        @endforeach
    </table>
@endif

<h3 style="text-align: right; margin-right: 50px;">Total Asset Cost - ₱{{ $cost }}</h3>

<br>
<div> <p><font size="4"  >Terms and Conditions:<br><br>
1.The issued item/s should be brought by the employee to work at all times.<br><br>
2.In the event that all item/s is lost or damaged by the employee, he/she should replace the item/s within one week or remit in full the amount corresponding to the lost or damaged item/s.<br><br>
3.There will be an audit of the items in every end of the month. Item/s shall remain as property of JCG MARKETING GROUP, INC. and issuance can be revoked anytime in discretion of the management.
</font></p></div>




<br>
<br>
<br>
<div >

<table>
    <tr>
        <td><font size="2" color="red" >Preferred by: </td><br>
        <td>___________________________</td>
		<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
		<td><font size="2" color="red" >Approved By: </td><br>
        <td>___________________________</td>
		
	</tr>
	<tr>
	
	</tr>
	
</table>
<div> <p><font size="2"  >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Signature Over Printed Name
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Signature Over Printed Name</font></p></div>

<table>
<td><font size="2" color="red" >Received by:</td><br>
		<td>___________________________</td>
		<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
		<td>Date Issued:</td>
		<td>___ / ____ / ____</td>
</table>
<div> <p><font size="2"  >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Signature Over Printed Name
<div align="center">

</table>
<br>
<br>



<br><br><br><br><br>
</div>



</div>
</div>
</body>


<div class="footer"><p align="center"><font size="3px">_________________________________________________________________________________________________________________________________________________________________________________ 
 <br>
 <br>
 KM.19East Service Rd, Brgy.SMDP, Para単aque City 1700 Philippines   
 <br>
 www.vesmach.com, info@vesmach.com   |   vesmachft@gmail.com  | (02) 8806 7620 | (02) 7219 1007 | 09176237695 </font></p></div>



</html>
