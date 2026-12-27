jQuery(function($){
 let frame;
 function sync(){ $('#vq-ids').val($('#vq-thumbs [data-id]').map(function(){return $(this).data('id')}).get().join(',')); }
 $('#vq-select').on('click',function(e){
  e.preventDefault();
  if(!frame){frame=wp.media({title:'Agregar fotos a la galería',button:{text:'Agregar seleccionadas'},multiple:true,library:{type:'image'}});
   frame.on('select',function(){frame.state().get('selection').each(function(m){
    const a=m.toJSON();if($('#vq-thumbs [data-id="'+a.id+'"]').length)return;
    const box=$('<div>').attr('data-id',a.id);
    $('<img>').attr('src',a.sizes?.thumbnail?.url||a.url).css({width:120,height:90,objectFit:'cover'}).appendTo(box);
    $('<br>').appendTo(box);$('<button type="button" class="button vq-remove">Quitar</button>').appendTo(box);
    $('#vq-thumbs').append(box);
   });sync();});
  }frame.open();
 });
 $('#vq-thumbs').on('click','.vq-remove',function(){$(this).parent().remove();sync()});
});
