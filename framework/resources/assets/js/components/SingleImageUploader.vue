<template>
    <div>
        <div class="form-group">
            <img class="img-fluid"
                 style="cursor: pointer;"
                 @click="chooseImage"
                 :width="pw"
                 :height="ph"
                 :src="value ? value :  (image ? image : defaultImage)"
                 alt=""
                 @error="defaultBrokenImage"/>
            <input
                    type="file"
                    accept="image/jpeg,image/png"
                    ref="choosefile"
                    @change="uploadImage"
                    style="display: none;"
                    :data-size="size"
            />
        </div>
        <div>
            <label class="font-weight-lighter text-muted">
                Maximum Size: {{ size }} MB
                <br/>
                Dimensions: W: {{ pw }} * H: {{ ph}}
            </label>
        </div>
    </div>
</template>

<script>
    export default {
        name: "SingleImageUploader",

        data: function () {
            return {

            }
        },

        props: {
            image: {},
            value: {},
            size: {},
            pw: {},
            ph: {},
            defaultImage: {},
            isDisable: {
                type: Boolean,
                default: false,
            }
        },

        methods: {
            defaultBrokenImage(e) {
                e.target.src = this.defaultImage
            },

            chooseImage() {
                this.$refs.choosefile.value = null;
                this.$refs.choosefile.click();
            },

            uploadImage(event) {
                const defaultSize = $(event.target).data('size')

                var input = event.target;
                if (input.files && input.files[0]) {
                    const size = input.files[0].size / 1024 / 1024
                    if (size < defaultSize) {
                        var reader = new FileReader()
                        reader.onload = (e) => {
                            this.$emit('input', e.target.result)
                        }
                        reader.readAsDataURL(input.files[0]);
                    } else {
                        $.dialog({
                            title: this.label + ' Size',
                            content: `${ this.label } size must be less than  ${ defaultSize }  MB`
                        });
                    }
                }
            }
        }
    }
</script>

<style scoped>

</style>
