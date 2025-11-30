$(document).ready(function() {
    // Funzione per recuperare i messaggi dal server
    function getMessages() {
        $.ajax({
            url: 'get_messages.php',
            type: 'GET',
            success: function(data) {
                $('.chat-messages').html(data);
            }
        });
    }

    // Recupera i messaggi iniziali
    getMessages();

    // Invia un nuovo messaggio senza ricaricare la pagina
    $('form').submit(function(event) {
        event.preventDefault(); // Previene il comportamento predefinito del submit del form
        var nickname = '<?php echo $nickname; ?>';
        var content = $('#content').val();
        $.ajax({
            url: 'send_message.php',
            type: 'POST',
            data: {nickname: nickname, content: content},
            success: function(response) {
                // Pulisci il campo del messaggio
                $('#content').val('');
                // Aggiorna i messaggi
                getMessages();
            }
        });
    });

    // Aggiorna i messaggi ogni 5 secondi
    setInterval(getMessages, 5000);
});
