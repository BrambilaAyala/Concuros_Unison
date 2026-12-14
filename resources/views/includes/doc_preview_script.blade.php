@once
@push('scripts')
<script>
    function setupImagePreview(inputId, wrapperId, imgId, infoId) {
        var input = document.getElementById(inputId);
        var wrapper = document.getElementById(wrapperId);
        var img = document.getElementById(imgId);
        var info = document.getElementById(infoId);
        if (!input || !wrapper || !img) return;

        input.addEventListener('change', function () {
            var file = this.files && this.files[0];
            if (!file) {
                wrapper.style.display = 'none';
                img.src = '';
                return;
            }
            if (!file.type.match('image.*')) {
                wrapper.style.display = 'none';
                return;
            }
            var reader = new FileReader();
            reader.onload = function (e) {
                img.src = e.target.result;
                if (info) {
                    var sizeKb = Math.round(file.size / 1024);
                    info.textContent = file.name + ' (' + sizeKb + ' KB)';
                }
                wrapper.style.display = 'block';
            };
            reader.readAsDataURL(file);
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        setupImagePreview('constancia_escuela', 'preview_constancia_wrapper', 'preview_constancia_img', 'preview_constancia_info');
        setupImagePreview('constancia', 'preview_constancia_wrapper', 'preview_constancia_img', 'preview_constancia_info');
        setupImagePreview('foto', 'preview_foto_wrapper', 'preview_foto_recortada', 'preview_foto_info');
    });
</script>
@endpush
@endonce
