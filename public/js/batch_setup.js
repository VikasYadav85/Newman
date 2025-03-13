
  
  const toggleTableSelect = document.getElementById('Numeric');
    const inputFields = document.getElementsByClassName('input_field'); 
    const myTable = document.getElementById('myTable');

    toggleTableSelect.addEventListener('change', function () {
        const selectedOption = toggleTableSelect.value;
        function restrictToNumeric(inputField) {
            inputField.addEventListener('input', function () {
                const numericValue = inputField.value.replace(/[^0-9]/g, '');
                inputField.value = numericValue;
            });
        }

        if (selectedOption === 'numeric') {
            myTable.style.display = 'table'; 
            
            document.getElementById("Numeric").style.pointerEvents = "none";
            for (let i = 0; i < inputFields.length; i++) {
                restrictToNumeric(inputFields[i]);
                $( "p" ).addClass( "myClass yourClass" );
            }
        } else if (selectedOption === 'Alphanumeric') {
            myTable.style.display = 'table'; 

            document.getElementById("Numeric").style.pointerEvents = "none";

            for (let i = 0; i < inputFields.length; i++) {
                inputFields[i].removeEventListener('input');
            }
        }
    });
  $(document).ready(function () {
    // Initialize the time picker for elements with the "timepicker" class
    $(".timepicker").timepicker();
});



