<template>
    <div>
        <date-picker
                v-model="date"
                type="date"
                :placeholder="placeholder"
                :valueType="date_format"
        ></date-picker>
    </div>
</template>

<script>
    import DatePicker from 'vue2-datepicker'
    import 'vue2-datepicker/index.css'

    export default {
        name: "DatePicker",

        components: {
            DatePicker
        },

        props: {
            value: {},
            placeholder: {},
            is12Hours: {
                type: Boolean,
                default: false,
            },
        },

        watch: {
            date: function (value) {
                this.$emit('input', value)
            },
        },

        mounted() {
            alert(111)
            if (this.value) {
                this.date = this.value
            }
        },

        data: function () {
            return {
                date: '',
                moment: moment,
                date_format: 'YYYY-MM-DD',
            }
        },
    }
</script>

<style lang="scss">
    .vue-daterange-picker {
        width: 100%;

        .drp-calendar {
            padding-left: 15px !important;
        }
    }

    .has-error .form-control {
        border-color: #e73d4a !important;
        -webkit-box-shadow: inset 0 1px 1px rgba(0, 0, 0, .075) !important;
        box-shadow: inset 0 1px 1px rgba(0, 0, 0, .075) !important;
    }
</style>
