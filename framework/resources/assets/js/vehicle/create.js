createRole = new Vue({
    el: '#vehicle_create',
    data: {
        data: {
            'make':'',
		    'model':'',
			'model_kh':'',
			'color_kh':'',
			'year':'',
			'engine_type':'',
			'horse_power':'',
			'color':'',
			'vin':'',
			'license_plate':'',
			'int_mileage':'',
			'vehicle_group':'',
			'user_id':'',
			'license_expiry_date':'',
			'register_expiry_date' : '',
			'in_service':'',
			'vehicle_type' :'',
            'maximum_delivery_distance':'',
            'fuel_consumption':'',
            'pump_built_in':'',
            'pump_consumption':'',
            'fuel_for_mission':'',
            'vehicle_image':''
			// 'vehicle_image' => $request->get('vehicle_image'),
        }
    },

    methods: {
        // getMaximum_Delivery_Distance0(){
        //     this.getMaximum_Delivery_Distance()
        // },
        // getMaximum_Delivery_Distance1(){
        //    this.getMaximum_Delivery_Distance()
        // },

        getMaximum_Delivery_Distance(){
            if(this.data.maximum_delivery_distance && this.data.fuel_consumption && this.data.pump_consumption && this.data.pump_built_in == "1") {
                this.data.fuel_for_mission = parseFloat(this.data.maximum_delivery_distance) * parseFloat(this.data.fuel_consumption) + parseFloat(this.data.pump_consumption);
            }
            if(this.data.maximum_delivery_distance && this.data.fuel_consumption && this.data.pump_consumption && this.data.pump_built_in == "0") {
                this.data.fuel_for_mission = parseFloat(this.data.maximum_delivery_distance) * parseFloat(this.data.fuel_consumption) +"("+this.data.pump_consumption+")";
            }
        },

        uploadImage(event) {
            let image = event.target.files[0];
            let reader = new FileReader();
            reader.readAsDataURL(image);
            reader.onload = event =>{
                this.data.vehicle_image = event.target.result
            }
        },
        submit() {
            this.data.register_expiry_date=$('#reg_exp_date').val();
            this.data.license_expiry_date=$('#lic_exp_date').val();
            axios.post(url+`/vehicles/store`,this.data
                // 'model':this.data.model,
                // 'color':this.data.color,
                // 'make':this.data.make,
                // 'model_kh':this.data.model_kh,
                // 'color_kh':this.data.color_kh,
                // 'year':this.data.year,
                // 'engine_type':this.data.engine_type,
                // 'horse_power':this.data.horse_power,
                // 'vin':this.data.vin,
                // 'license_plate':this.data.license_plate,
                // 'int_mileage':this.data.int_mileage,
                // 'vehicle_group':this.data.vehicle_group,
                // 'user_id':this.data.user_id,
                // 'lic_exp_date':this.data.license_expiry_date,
                // 'reg_exp_date' : this.data.register_expiry_date,
                // 'in_service':this.data.in_service,
                // 'type_id' :this.data.vehicle_type,
                // 'vehicle_image':this.data.vehicle_image,
                // 'maximum_delivery_distance':this.data.maximum_delivery_distance,
                // 'fuel_consumption':this.data.fuel_consumption,
                // 'pump_built_in':this.data.pump_built_in,
                // 'pump_consumption':this.data.pump_consumption,
                // 'fuel_for_mission':this.data.fuel_for_mission,
            ).then(res => {
                if(res.data.success) {
                    window.location.href = '/vehicles';
                } else {
                    $.confirm({
                        title: 'Message!',
                        content: 'Can not create vehicle!',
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
                    content: 'Can not create vehicle!',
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
    },

    watch: {
        'data.maximum_delivery_distance'() {
            this.getMaximum_Delivery_Distance();
        },
        'data.pump_consumption'(){
            this.getMaximum_Delivery_Distance();
        },
        'data.fuel_consumption' (){
            this.getMaximum_Delivery_Distance();
        }
    }
    });
