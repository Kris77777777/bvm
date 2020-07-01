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
         alert(this.data.register_expiry_date);
         alert(this.data.license_expiry_date)
            axios.post(url+`/vehicles/store`,{
                'model':this.data.model,
                'color':this.data.color,
                'make':this.data.make,
                'model_kh':this.data.model_kh,
                'color_kh':this.data.color_kh,
                'year':this.data.year,
                'engine_type':this.data.engine_type,
                'horse_power':this.data.horse_power,
                'vin':this.data.vin,
                'license_plate':this.data.license_plate,
                'int_mileage':this.data.int_mileage,
                'vehicle_group':this.data.vehicle_group,
                'user_id':this.data.user_id,
                'lic_exp_date':this.data.license_expiry_date,
                'reg_exp_date' : this.data.register_expiry_date,
                'in_service':this.data.in_service,
                'type_id' :this.data.vehicle_type,
                'vehicle_image':this.data.vehicle_image,
                'maximum_delivery_distance':this.data.maximum_delivery_distance,
                'fuel_consumption':this.data.fuel_consumption,
                'pump_built_in':this.data.pump_built_in,
                'pump_consumption':this.data.pump_consumption,
                'fuel_for_mission':this.data.fuel_for_mission,
            }).then(response => {
                if (response.data.success) {
                    window.location.href = '/vehicles';
                } else {
                    $.confirm({
                        title: 'Message!',
                        content: response.data.message,
                        type: 'orange',
                        typeAnimated: true,
                        buttons: {
                            close: {
                                text: 'Close',
                            },
                        }
                    });
                    hideLoading()
                }
                this.button_submit = true;
            }).catch(error => {
                this.button_submit = true;
                // hideLoading();
                $.confirm({
                    title: 'Message!',
                    content: 'Can not add role!',
                    type: 'orange',
                    typeAnimated: true,
                    buttons: {
                        close: {
                            text: 'Close',
                        },
                    }
                });
                console.log(error)
            })
        },

        // checkModule(module) {
        //     const checked = $('#module' + module).is(':checked');
        //     const module_target = $('input[type="checkbox"][data-module=' + module + ']');
        //     const module_array = module_target.map(function (idx, ele) {
        //         return $(ele).val();
        //     });
        //
        //     if (checked) {
        //         this.data.permissions = _.union(this.data.permissions, module_array);
        //     } else {
        //         this.data.permissions = _.difference(this.data.permissions, module_array);
        //     }
        //
        //     module_target.prop('checked', checked);
        // },
        //
        // checkAction(e) {
        //     const module = $(e.target).data('module');
        //
        //     $('#module' + module).prop('checked', $('input[type="checkbox"][data-module=' + module + ']:checked').length === $('input[type="checkbox"][data-module=' + module + ']').length)
        // }
    }
});
