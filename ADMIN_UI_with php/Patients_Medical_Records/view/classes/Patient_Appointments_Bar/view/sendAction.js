function sendAction(id, user_id, action) {
                                    const formData = new FormData();
                                    formData.append('id', id);
                                    formData.append('user_id', user_id);
                                    formData.append('action', action);

                                    fetch('classes/Patient_Appointments_Bar/controller/patients_appointment_bar_controller.php', {
                                        method: 'POST',
                                        body: formData
                                    })
                                    .then(res => res.text())
                                    .then(msg => {
                                        alert(msg);          
                                        location.reload();   
                                    });
                                }