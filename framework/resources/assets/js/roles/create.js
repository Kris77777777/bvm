createRole = new Vue({
    el: '#createRole',
    data: {
        data: {
            permissions: []
        },

        button_submit: true
    },

    methods: {
        submit() {
            axios.post(`/roles`,
                this.data
            ).then(response => {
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
                    hideLoading()
                }
                this.button_submit = true;
            }).catch(error => {
                this.button_submit = true;
                hideLoading();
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

        checkModule(module) {
            const checked = $('#module'+module).is(':checked');
            const module_target = $('input[type="checkbox"][data-module='+module+']');
            const module_array = module_target.map(function (idx, ele) {
                                    return $(ele).val();
                                });

            if(checked) {
                this.data.permissions = _.union(this.data.permissions, module_array);
            } else {
                this.data.permissions = _.difference(this.data.permissions, module_array);
            }

            module_target.prop('checked', checked);
        },

        checkAction(e) {
            const module = $(e.target).data('module');

            $('#module' + module).prop('checked', $('input[type="checkbox"][data-module='+module+']:checked').length === $('input[type="checkbox"][data-module='+module+']').length)
        }
    }
});
