new Vue({
    el:'#editCustomerLocation',
    data:{
        data: customer_location,
        // data : {
            // location_code :  customer_location.location_code,
            // client_no : customer_location.client_no,
            // number_of_location : customer_location.number_of_location,
            // client_no_shortcut : customer_location.client_no_shortcut,
            // station_id : customer_location.station_id,
            // province_id : customer_location.province_id,
            // delivery_location_no : customer_location.delivery_location_no,
            // sub_client : customer_location.sub_client,
            // street_no : customer_location.street_no,
            // village : customer_location.village,
            // district : customer_location.district,
            // commune : customer_location.commune,
            // km : customer_location.km,
            // contact_no : customer_location.contact_no,
            // nature_of_truck_delivery : customer_location.nature_of_truck_delivery,
            // address : customer_location.address,
            // logo : customer_location.logo,
            // longitude : customer_location.longitude,
            // latitude : customer_location.latitude,
        //     customer_id : '',
        //     provinces : provinces,
        //     stations : stations,
        //     station_code : '',
        //     province_code : '',
        //     station_no : '',
        //     direction_id : customer_location.direction_id,
        // },
        sub_customers : sub_customers,
        stations : stations,
        provinces: provinces,
        districts : [],
        communes : [],
        villages : [],
        new_image  :  '',
        oldImage :  customer_location.logo,
        sub_customer_no : null,
        directions : directions,
    },
    mounted(){
        let sta = this.stations.find(station=>station.id == this.data.station_id);
        this.data.station_code=sta.code
        this.data.station_no=sta.name
        let pro = this.provinces.find(x=>x.id == this.data.province_id);
        this.data.province_code=pro.code
        let sub_custorm = this.sub_customers.find(sub_customer=>sub_customer.id == this.data.sub_customer_id);
        this.data.sub_customer_name=sub_custorm.name

        this.getDistrict();
        // this.getCommune();
        // this.getVillage();
    },
    methods: {
        getSubCustomer(){
            let sub_custorm = this.sub_customers.find(sub_customer=>sub_customer.id == this.data.sub_customer_id);
            this.data.sub_customer_name=sub_custorm.name
            this.sub_customer_no=sub_custorm.customer_no
        },
        getStation() {
            let sta = this.stations.find(station=>station.id == this.data.station_id);
            this.data.station_code=sta.code
            this.data.station_no=sta.name
        },
        // getProvince() {
        //     let pro = this.provinces.find(x=>x.id == this.data.province_id);
        //     this.data.province_code=pro.code
        // },
        getDistrict(){
            let result_districts = districts.filter(x=>x.province_id == this.data.province_id);
            this.districts = [];
            this.districts = result_districts;
            $('.district_select2').val(null).trigger('change');
            // $('.commune_select2').trigger('change').val(null);
            // $('.village_select2').trigger('change').val(null);
            this.getCommune();

            let pro = this.provinces.find(x=>x.id == this.data.province_id);
            this.data.province_code=pro.code
        },

        getCommune(){
            let result_communes = communes.filter(x=>x.district_id == this.data.district_id);
            this.communes = result_communes;
            $('.commune_select2').val(null).trigger('change');
            $('.village_select2').val(null).trigger('change');
            //  this.data.commune_id = '';
            // this.data.village_id = '';
            this.getVillage();
        },

        getVillage(){
            let result_villages = villages.filter(x=>x.commune_id == this.data.commune_id);
            this.villages = result_villages
        },

        uploadImageLogo(event) {
            let image = event.target.files[0];
            let reader = new FileReader();
            reader.readAsDataURL(image);
            reader.onload = event =>{
                this.data.logo = event.target.result
                this.new_image = event.target.result
            }
        },
        save() {
            this.data.longitude= $('#longitude').val();
            this.data.latitude= $('#latitude').val();
            this.data.client_no=$('#client_no').val();
            this.data.customer_id=$('#customer_id').val();
            // this.data.sub_client=$('#sub_client').val();
            // axios.post(`${url}/customers/location/${customer_location.id}/update`, this.data,{
                axios.post(`${url}/customers/location/${customer_location.id}/update`,{
                    'location_code':this.data.location_code,
                    'customer_id':this.data.customer_id,
                    'client_no':this.data.client_no,
                    'number_of_location':this.data.number_of_location,
                    'client_no_shortcut':this.data.client_no_shortcut,
                    'station_id':this.data.station_id,
                    'province_id':this.data.province_id,
                    'direction_id':this.data.direction_id,
                    'delivery_location_no':this.data.delivery_location_no,
                    'sub_customer_id':this.data.sub_customer_id,
                    'street_no':this.data.street_no,
                    'village':this.data.village,
                    'district':this.data.district,
                    'commune':this.data.commune,
                    'km':this.data.km,
                    'contact_no':this.data.contact_no,
                    'nature_of_truck_delivery':this.data.nature_of_truck_delivery,
                    'address':this.data.address,
                    'logo':this.new_image,
                    'longitude':this.data.longitude,
                    'latitude':this.data.latitude,
                    'new_image': this.new_image,
                    'old_image' : this.oldImage,
                    'mission_allowance':this.data.mission_allowance
            }).then(res => {
                if(res.data.success) {
                    window.location.replace(url + '/customers/'+ this.data.customer_id+'/edit#locations-tab');
                } else {
                    $.confirm({
                        title: 'Error!',
                        content: 'Can not create customer!',
                        type: 'orange',
                        typeAnimated: true,
                        buttons: {
                            close: {
                                text: 'Close',
                            },
                        }
                    });
                }
            }).catch(err => {
                $.confirm({
                    title: 'Message!',
                    content: 'Can not create customer!',
                    type: 'orange',
                    typeAnimated: true,
                    buttons: {
                        close: {
                            text: 'Close',
                        },
                    }
                });
            });
        },

        submit() {
            this.$validator.validateAll().then((result) => {
                if(result) {
                    this.save();
                } else {
                    window.scrollTo(0, 0);
                }
            })
        },
        getAddress(){
            if(this.data.location_code && this.data.sub_customer_name && this.data.station_no && this.data.street_no && this.data.village && this.data.commune && this.data.province_code) {
                this.data.address = this.data.location_code+':,'+ this.data.sub_customer_name +','+this.data.station_no+','+this.data.street_no+','+this.data.village+','+ this.data.commune +','+ this.data.province_code
            // if(this.data.location_code && this.data.station_no && this.data.street_no && this.data.village && this.data.commune && this.data.province_code) {
            //     this.data.address = this.data.location_code+':,' +','+this.data.station_no+','+this.data.street_no+','+this.data.village+','+ this.data.commune +','+ this.data.province_code

            }
        },
        getLocationCode(){
            if(this.data.client_no_shortcut && this.data.station_code && this.data.province_code && this.data.delivery_location_no){
                this.data.location_code=this.data.client_no_shortcut+'-'+this.data.province_code+'.'+this.data.station_code+'.'+this.data.delivery_location_no
            }
        },
    },

    watch: {
        'data.location_code' (){
            this.getAddress();
        },

        'data.sub_customer_name' (){
            this.getAddress();
        },
        'data.station_no'(){
            this.getAddress()
        },
        'data.street_no'(){
            this.getAddress()
        },
        'data.village' (){
            this.getAddress();
        },
        'data.commune' (){
            this.getAddress();
        },
        'data.province_code' (){
            this.getAddress();
        },
        'data.client_no_shortcut'(){
            this.getLocationCode()
        },
        'data.province_code' (){
            this.getLocationCode()
        },
        'data.station_code' (){
            this.getLocationCode()
        },
        'data.delivery_location_no' (){
            this.getLocationCode()
        }
    },
});