$(document).ready(function(){
    $('.like').on('click', function(){
            var postid = $(this).data('id');
                $post = $(this);

            $.ajax({
                    url: 'feed.php',
                    type: 'post',
                    data: {
                            'liked': 1,
                            'postid': postid
                    },
                    success: function(response){
                            $post.parent().find('span.likes_count').text(response + " likes");
                            $post.addClass('hide');
                            $post.siblings().removeClass('hide');
                    }
            });
    });

    $('.unlike').on('click', function(){
            var postid = $(this).data('id');
            $post = $(this);

            $.ajax({
                    url: 'view.php',
                    type: 'post',
                    data: {
                            'unliked': 1,
                            'postid': postid
                    },
                    success: function(response){
                            $post.parent().find('span.likes_count').text(response + " likes");
                            $post.addClass('hide');
                            $post.siblings().removeClass('hide');
                    }
            });
    }); 
    
});