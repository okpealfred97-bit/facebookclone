/**
 * Facebook Clone Main JavaScript
 */

$(document).ready(function() {
    // Handle Post Creation via AJAX
    $('#createPostModal form').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        
        $.ajax({
            url: 'ajax/create_post.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                const res = JSON.parse(response);
                if (res.status === 'success') {
                    location.reload();
                } else {
                    alert(res.message);
                }
            }
        });
    });

    // Handle Reactions
    $(document).on('click', '.reaction-btn', function() {
        const postId = $(this).data('post-id');
        const type = $(this).data('type');
        
        $.post('ajax/react.php', { post_id: postId, type: type }, function(response) {
            // Update reaction count in UI
        });
    });

    // Handle Friend Requests
    $('.add-friend-btn').on('click', function() {
        const userId = $(this).data('user-id');
        const btn = $(this);
        
        $.post('ajax/friend_request.php', { user_id: userId, action: 'send' }, function(response) {
            btn.text('Request Sent').addClass('disabled');
        });
    });
});
