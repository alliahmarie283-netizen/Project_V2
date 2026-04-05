<script>
$(document).ready(function() {
    function get_region() {
        $.ajax({
            url: '/api/regions',
            method: 'GET',
            success: function (response) {
                const regionSelect = document.getElementById('inp_region');
                regionSelect.innerHTML = '<option value="">-- SELECT REGION --</option>';

                response.forEach(function (region) {
                    const option = document.createElement('option');
                    option.value = region.regCode;
                    option.textContent = region.regDesc;
                    regionSelect.appendChild(option);
                });
            },
            error: function (error) {
                console.error('An error occurred', error);
            }
        });
    }

    function get_province(code) {
        if (!code) return;
        $.ajax({
            url: '/api/province/' + code,
            type: 'GET',
            success: function(response) {
                const provinceSelect = document.getElementById('inp_province');
                provinceSelect.innerHTML = '<option value="">--SELECT PROVINCE--</option>';

                response.forEach(function(province) {
                    const option = document.createElement('option');
                    option.value = province.provCode;
                    option.textContent = province.provDesc;
                    provinceSelect.appendChild(option);
                });
            },
            error: function(error) {
                console.error("An error occurred: ", error);
            }
        });
    }

    function get_citymun(code) {
        if (!code) {
            document.getElementById('inp_citymun').innerHTML = '<option value="">--SELECT CITY/MUNICIPALITY--</option>';
            document.getElementById('inp_barangay').innerHTML = '<option value="">--SELECT BARANGAY--</option>';
            return;
        }
        $.ajax({
            url: '/api/citymun/' + code,
            type: 'GET',
            success: function(response) {
                const citymunSelect = document.getElementById('inp_citymun');
                citymunSelect.innerHTML = '<option value="">--SELECT CITY/MUNICIPALITY--</option>';
                document.getElementById('inp_barangay').innerHTML = '<option value="">--SELECT BARANGAY--</option>';

                response.forEach(function(citymun) {
                    const option = document.createElement('option');
                    option.value = citymun.citymunCode;
                    option.textContent = citymun.citymunDesc;
                    citymunSelect.appendChild(option);
                });
            },
            error: function(error) {
                console.error("An error occurred: ", error);
            }
        });
    }

    function get_barangay(code) {
        if (!code) {
            document.getElementById('inp_barangay').innerHTML = '<option value="">--SELECT BARANGAY--</option>';
            return;
        }
        $.ajax({
            url: '/api/barangay/' + code,
            type: 'GET',
            success: function(response) {
                const barangaySelect = document.getElementById('inp_barangay');
                barangaySelect.innerHTML = '<option value="">--SELECT BARANGAY--</option>';

                response.forEach(function(barangay) {
                    const option = document.createElement('option');
                    option.value = barangay.brgyCode;
                    option.textContent = barangay.brgyDesc;
                    barangaySelect.appendChild(option);
                });
            },
            error: function(error) {
                console.error("An error occurred: ", error);
            }
        });
    }

    get_region();

    $('#inp_region').on('change', function() {
        get_province(this.value);
        document.getElementById('inp_citymun').innerHTML = '<option value="">--SELECT CITY/MUNICIPALITY--</option>';
        document.getElementById('inp_barangay').innerHTML = '<option value="">--SELECT BARANGAY--</option>';
    });

    $('#inp_province').on('change', function() {
        get_citymun(this.value);
    });

    $('#inp_citymun').on('change', function() {
        get_barangay(this.value);
    });
});
</script>