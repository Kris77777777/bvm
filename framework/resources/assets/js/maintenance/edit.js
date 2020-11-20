maintenance_vue = new Vue({
    el: '#EditMaintenance',
    data: {
        maintenance_vendors: maintenance_vendors,
        temp: {
            maintenance_id: id,
            vendor_id: null,
            amount: null,
            note: null,
            maintenance_type_ids: [],
            maintenance_vendor_files: [],
            status: 'pending'
        },
        file_id: null,
        file_index: null,
        button_add_new: true,
        remove_maintenance_vendor_index: null,
        vehicle_id: vehicle_id,
        status:''
    },
    mounted() {
        this.status=status;

    },
    methods: {
        checkStatus()
        {
            let pending = false;
            let rejected = false;
            this.maintenance_vendors.forEach(maintenance_vendor => {
                if(maintenance_vendor.status == 'reject') {
                    rejected = true;
                    return;
                }

                if(maintenance_vendor.status == 'pending') pending = true;
            });

            if(rejected) return 'rejected';

            return pending ? 'pending' : 'completed';
        },
        uploadFile(index, event)
        {
            const input = event.target;

            if (input.files && input.files[0]) {
                const file = input.files[0];

                const extension = file.name.substr(file.name.lastIndexOf('.') + 1);

                const reader = new FileReader();
                reader.onload = (e) => {
                    if(index == -1 ) {
                        this.temp.maintenance_vendor_files.push({
                            url: e.target.result,
                            file_name: file.name,
                            file_ext: extension
                        });
                    } else {
                        this.maintenance_vendors[index].maintenance_vendor_files.push({
                            url: e.target.result,
                            file_name: file.name,
                            file_ext: extension
                        });
                    }
                };
                reader.readAsDataURL(input.files[0]);
            }
        },

        removeFile()
        {
            if(this.file_id == -1) {
                this.temp.maintenance_vendor_files.splice(this.file_index, 1);
            } else {
                this.maintenance_vendors[this.file_id].maintenance_vendor_files.splice(this.file_index, 1);
            }
        },

        addMaintenanceVendor()
        {
            // if(!this.temp.vendor_id || !this.temp.amount) {
            if(!this.temp.amount) {
                $.confirm({
                    title: 'Message!',
                    content: 'Please fill amount field!',
                    type: 'orange',
                    typeAnimated: true,
                    buttons: {
                        close: {
                            text: 'Close',
                        },
                    }
                });
                this.button_add_new = true;
                return;
            }

            axios.post('/maintenance_vendor', this.temp)
                .then(res => {
                    if(res.data.success)
                    {
                        this.temp.maintenance_id = res.data.data.maintenance_id;
                        this.temp.id = res.data.data.id;
                        this.maintenance_vendors.push(Object.assign({}, this.temp));
                        this.temp = {
                            maintenance_id: id,
                            vendor_id: null,
                            amount: null,
                            note: null,
                            maintenance_vendor_files: [],
                            maintenance_type_ids: [],
                            status: 'pending'
                        };
                        setTimeout(function () {
                            $(".select2-vendor").select2({placeholder: 'Select Vehicle'});

                            $(".select2-maintenance_type").select2({placeholder: 'Select Maintenance Types'})
                                .select2({placeholder: 'Select Maintenance Types'})
                                .on('select2:unselect', function (e) {
                                    maintenance_vue.removeMaintenanceType($(this).data('id'), e.params.data.id);
                                });
                        })
                    } else {
                        $.confirm({
                            title: 'Message!',
                            content: 'Something went wrong!',
                            type: 'orange',
                            typeAnimated: true,
                            buttons: {
                                close: {
                                    text: 'Close',
                                },
                            }
                        });
                    }
                    this.button_add_new = true;
                }).catch(err => {
                  this.button_add_new = true;
                $.confirm({
                    title: 'Message!',
                    content: 'Something went wrong!',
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

        saveMaintenanceVendor(id)
        {
            // if(!this.maintenance_vendors[id] || !this.maintenance_vendors[id].vendor_id || !this.maintenance_vendors[id].amount) {
            if(!this.maintenance_vendors[id].amount) {
                $.confirm({
                    title: 'Message!',
                    content: 'Please fill vendor or amount field!',
                    type: 'orange',
                    typeAnimated: true,
                    buttons: {
                        close: {
                            text: 'Close',
                        },
                    }
                });
                this.button_add_new = true;
                return;
            }

            axios.patch('/maintenance_vendor/' + this.maintenance_vendors[id].id , this.maintenance_vendors[id])
                .then(res => {
                    if(res.data.success)
                    {
                        $.confirm({
                            title: 'Message!',
                            content: 'Update successfully!',
                            type: 'green',
                            typeAnimated: true,
                            buttons: {
                                ok: {
                                    text: 'OK',
                                    btnClass: 'btn-green',
                                },
                            }
                        });
                    } else {
                        $.confirm({
                            title: 'Message!',
                            content: 'Update successfully!',
                            type: 'green',
                            typeAnimated: true,
                            buttons: {
                                ok: {
                                    text: 'OK',
                                    btnClass: 'btn-green',
                                },
                            }
                        });
                    }
                    this.button_add_new = true;
                }).catch(err => {
                    this.button_add_new = true;
                $.confirm({
                    title: 'Message!',
                    content: 'Something when wrong',
                    type: 'orange',
                    typeAnimated: true,
                    buttons: {
                        close: {
                            text: 'Close'
                        }
                    }
                });
                });
            this.status=this.checkStatus();
        },

        removeMaintenanceVendor()
        {
            axios.delete('/maintenance_vendor/' + this.maintenance_vendors[this.remove_maintenance_vendor_index].id)
                .then(res => {
                    if(res.data.success)
                    {
                        this.maintenance_vendors.splice(this.remove_maintenance_vendor_index, 1);
                        $.confirm({
                            title: 'Message!',
                            content: 'Delete successfully!',
                            type: 'orange',
                            typeAnimated: true,
                            buttons: {
                                close: {
                                    text: 'Close'
                                }
                            }
                        });
                    } else {
                        $.confirm({
                            title: 'Message!',
                            content: 'Something went wrong!',
                            type: 'orange',
                            typeAnimated: true,
                            buttons: {
                                close: {
                                    text: 'Close'
                                }
                            }
                        });
                    }
                }).catch(err => {
                this.button_add_new = true;
                $.confirm({
                    title: 'Message!',
                    content: 'Something went wrong!',
                    type: 'orange',
                    typeAnimated: true,
                    buttons: {
                        close: {
                            text: 'Close'
                        }
                    }
                });
            });
            this.status=this.checkStatus();
        },

        removeMaintenanceType(id, value)
        {
            if(id == -1) {
                const index = this.temp.maintenance_type_ids.findIndex(type_id => type_id == value);

                if(index != -1) {
                    this.temp.maintenance_type_ids.splice(index, 1);
                }
            } else {
                const index = this.maintenance_vendors[id].maintenance_type_ids.findIndex(type_id => type_id == value);

                if(index != -1) {
                    this.maintenance_vendors[id].maintenance_type_ids.splice(index, 1);
                }
            }
        }
    },

    computed: {
        // maintenance_vendors()
        // {
        //     for (var i = 0; i < this.maintenance_vendors.length; i++) {
        //         maintenance_vendors[i].status
        //         console.log( maintenance_vendors[i].status)
        //     }
        //
        // },
        total_amount()
        {
            return _.sumBy(this.maintenance_vendors, function(o) { return parseFloat(o.amount); });
        },

        // status()
        // {
        //     let pending = false;
        //     let rejected = false;
        //     this.maintenance_vendors.forEach(maintenance_vendor => {
        //         if(maintenance_vendor.status == 'reject') {
        //             rejected = true;
        //             return;
        //         }
        //
        //         if(maintenance_vendor.status == 'pending') pending = true;
        //     });
        //
        //     if(rejected) return 'rejected';
        //
        //     return pending ? 'pending' : 'completed';
        // }
    },

    watch: {
        vehicle_id() {
            $('#inspection_ids').val(this.vehicle_id).trigger('change');
            $("#inspection_ids").select2("destroy");
            $("#inspection_ids").select2({placeholder: 'Select Inspection'});
        }
    }
});