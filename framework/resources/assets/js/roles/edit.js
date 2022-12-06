editRole = new Vue({
    el: '#editRole',
    data: {
        data: data,
        button_submit: true
    },

    methods: {
        submit() {
            axios.put(`/roles/${data.id}`,
                this.data
            ).then(response => {
                console.log(response);
                if (response.data.success) {
                    window.location.href = '/roles';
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
                    // hideLoading()
                }
                this.button_submit = true;
            }).catch(error => {
                this.button_submit = true;
                // hideLoading();
                $.confirm({
                    title: 'Message!',
                    content: 'Can not edit role!',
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

        checkModule(module) {
            const checked = $('input[data-main-module="'+module+'"]').is(':checked');
            const module_target = $('input[type="checkbox"][data-module="'+module+'"]');
            const module_array = module_target.map(function (idx, ele) {
                return $(ele).val();
            });

            if(checked) {
                this.data.permissions = _.unionWith(this.data.permissions, module_array, function (item1, item2) {
                    return item1 == item2;
                });
            } else {
                this.data.permissions = _.differenceWith(this.data.permissions, module_array, function (item1, item2) {
                    return item1 == item2;
                });
            }

            module_target.prop('checked', checked);
        },

        checkAction(e) {
            const module = $(e.target).data('module');

            $('input[data-main-module="'+module+'"]').prop('checked', $('input[type="checkbox"][data-module="'+module+'"]:checked').length === $('input[type="checkbox"][data-module="'+module+'"]').length)
        }
    },

    mounted() {
        const that = this;
        $('input[type="checkbox"][data-main-module]').each(function() {
            let module_array = [];

            $('input[type="checkbox"][data-module="'+$(this).data('main-module')+'"]').each(function () {
                module_array.push(parseInt($(this).val()));
            });

            $(this).prop('checked', _.difference(module_array, that.data.permissions).length === 0)
        })
    }
});