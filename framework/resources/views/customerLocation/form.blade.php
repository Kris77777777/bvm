<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Location Code <span style="color: red">*</span></label>
            <input type="text" class="form-control" v-model="data.location_code" required
                   disabled>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Number of Location <span style="color: red">*</span></label>
            <input type="number" class="form-control" name="number_of_location"
                   v-model="data.number_of_location" placeholder="Enter Number of Location"
                   required>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Customer No Shortcut <span style="color: red">*</span></label>
            <input type="text" class="form-control" name="client_no_shortcut" required
                   v-model="data.client_no_shortcut" placeholder="Enter Customer No Shortcut">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Station Code <span style="color: red">*</span></label>
            <select class="form-control station_select2" v-select2 required
                    v-model="data.station_id"
                    data-drop-right="true"
                    data-label="left"
                    data-width="100%" id="station_id" name="station_id" @change="getStation()">
                <option v-for="(station, index) in stations" :value="station.id">
                    @{{station.code}}-@{{station.name }}
                </option>
            </select>
        </div>
    </div>
</div>
<div class="row"> 
    <div class="col-md-6">
        <div class="form-group">
            <label>Street No <span style="color: red">*</span></label>
            <input type="number" class="form-control" v-model="data.street_no"
                   placeholder="Enter Number of Location" required>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Delivery Location No <span style="color: red">*</span></label>
            <input type="number" class="form-control" name="delivery_location_no"
                   v-model="data.delivery_location_no" placeholder="Enter Number of Location"
                   required>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Sub Customer <span style="color: red">*</span></label>
            <select class="form-control sub_customer_select2" v-select2 required
                    data-drop-right="true"
                    data-label="left"
                    v-model="data.sub_customer_id"
                    data-width="100%" id="sub_customer" @change="getSubCustomer()">
                <option v-for="(sub_customer, index) in sub_customers" :value="sub_customer.id">
                    @{{ sub_customer.name }}
                </option>
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Customer No<span style="color: red">*</span></label>
            <input type="text" class="form-control" id="client_no"
                   name="client_no" v-model="sub_customer_no"
                   disabled>
            @if(isset($customer))
                <input type="hidden" value="{{$customer->id}}" id="customer_id">
            @else
                <input type="hidden" value="{{$customer_location->customer_id}}" id="customer_id">
            @endif
        </div>
    </div>
</div>
<div class="row">
   
    <div class="col-md-6">
        <div class="form-group">
            <label>Province <span style="color: red">*</span></label><br>
            <select class="form-control province_select2" v-select2 required
                    v-model="data.province_id"
                    data-drop-right="true"
                    data-label="left"
                    data-width="100%" id="province_id" name="province_id"
                    @change="data.district_id = data.commune_id = data.village_id = null;getDistrict()">
                <option v-for="(province, index) in provinces" :value="province.id">
                    @{{province.code}}-@{{province.name}}
                </option>
            </select>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label>District <span style="color: red">*</span></label>
            <select class="form-control district_select2" v-select2 required
                    v-model="data.district_id"
                    data-drop-right="true"
                    data-label="left"
                    data-width="100%" id="district_id" name="district"
                    @change="data.commune_id = data.village_id = null;getCommune()">
                <option v-for="(district, index) in districts" :value="district.id" :key="'district-' + district.id">
                    -@{{district.name}}
                </option>
            </select>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Commune <span style="color: red">*</span></label>
            <select class="form-control commune_select2" v-select2 required
                    v-model="data.commune_id"
                    data-drop-right="true"
                    data-label="left"
                    data-width="100%" id="commune" name="commune"
                    @change="data.village_id = null;getVillage()"
                    >
                <option v-for="(commune, index) in communes" :value="commune.id" :key="'commune-' + commune.id">
                    -@{{commune.name}}
                </option>
            </select>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label>Village <span style="color: red">*</span></label>
            <select class="form-control village_select2" v-select2 required
                    v-model="data.village_id"
                    data-drop-right="true"
                    data-label="left"
                    data-width="100%" id="village" name="village">
        <option v-for="(village, index) in villages" :value="village.id" :key="'village-' + village.id">
            @{{ village.government_code }}-@{{village.name}}
        </option>
    </select>
            {{-- <input type="text" class="form-control" v-model="data.village" name="village"
                   required placeholder="Village"> --}}
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>KM <span style="color: red">*</span></label>
            <input type="number" class="form-control" v-model="data.km" required name="km"
                   placeholder="Enter KM">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Contact No <span style="color: red">*</span></label>
            <input type="number" class="form-control" v-model="data.contact_no"
                   name="contact_no" required placeholder="Enter Contact No">
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Nature of Truck Delivery <span style="color: red">*</span></label>
            <input type="text" class="form-control" v-model="data.nature_of_truck_delivery"
                   name="nature_of_truck_delivery" required
                   placeholder="Enter Natuer of Truck Delivery">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Address <span style="color: red">*</span></label>
            <input type="text" class="form-control" v-model="data.address" name="address"
                   required disabled>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Direction</label><b style="color: red">*</b><br>
            <select style="color:black;" class="form-control direction_select2" v-select2
                    v-model="data.direction_id" name="direction_id" id="direction_id" required>
                <option v-for="(direction, index) in directions" :value="direction.id">
                    @{{direction.name}}
                </option>
            </select>
        </div>
    </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>Mission Allowance ($)</label><b style="color: red">*</b>
                <input type="number" class="form-control" v-model="data.mission_allowance" required>
            </div>
        </div>
</div>