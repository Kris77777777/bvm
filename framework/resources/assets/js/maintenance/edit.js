import DatePicker from 'vue2-datepicker';
import 'vue2-datepicker/index.css';
import SingleSelect from '../components/SingleSelect'

new Vue({
    el: '#editMaintenance',
    components: {
        DatePicker,
        SingleSelect
    },
    data: {
        data: {
            id: data.id,
            vehicle_id: data.vehicle_id,
            request_date: '',
            truck_broken_date: '',
            repair_issue_id: data.repair_issue_id,
            description: data.description,
            state_id: data.state_id,
            maintenance_vendors: data.maintenance_vendors
        },
        states: states,
        vehicles: vehicles,
        vendors: vendors,
        repair_issues: repair_issues
    },
    mounted() {
        this.data.request_date = moment(data.request_date).format('DD-MM-YY')
        this.data.truck_broken_date = moment(data.truck_broken_date).format('DD-MM-YY')
    },
    methods: {
        disableDate(date) {
            return date > new Date();
        },

        save() {
            axios.post(`/maintenance/update`, this.data)
            .then(response => {
                if (response.data.success) {
                    window.location.href = '/maintenance';
                } else {
                    $.confirm({
                        title: 'Message!',
                        content:  'Oop! Something went wrong.',
                        type: 'orange',
                        typeAnimated: true,
                        buttons: {
                            close: {
                                text: 'Close',
                            },
                        }
                    });
                }
            }).catch(error => {
                $.confirm({
                    title: 'Message!',
                    content:  'Cannot update Maintenance!',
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
                if (result) {
                    this.save();
                } else {
                    //set Window location to top
                    window.scrollTo(0, 0);
                }
            })
        },

        uploadImage(event, index) {
            var input = event.target;
            var that = this
            if (input.files && input.files[0]) {
                const size = input.files[0].size / 1024 / 1024
                if(size < 2) {
                    var reader = new FileReader()
                    reader.onload = (e) => {
                        const type = e.target.result.split(';')[0].split('/')[1];
                        if(type == 'pdf') {
                            that.is_pdf = true
                        }else {
                            that.is_pdf = false
                        }
                        that.data.maintenance_vendors[index].reference = e.target.result
                    }

                    reader.readAsDataURL(input.files[0]);
                }else {
                    $.confirm({
                        title: 'Message!',
                        content:  'File size cannot greater than 2 MB.',
                        type: 'orange',
                        typeAnimated: true,
                        buttons: {
                            close: {
                                text: 'Close',
                            },
                        }
                    });
                }
                
            }
        },
        addRepairItem() {
            this.data.maintenance_vendors.push({
                'vendor_id': '',
                'note': '',
                'unit_cost': 0,
                'number_of_unit': 1,
                'total_amount': 0,
                'reference': '',
            })
        },
        removeRepairItem(index) {
            this.$delete(this.data.maintenance_vendors, index)
        },

        sumTotalAmount(index) {
            this.data.maintenance_vendors[index].total_amount =  parseFloat(this.data.maintenance_vendors[index].unit_cost) * parseFloat(this.data.maintenance_vendors[index].number_of_unit)
        }
    }
});