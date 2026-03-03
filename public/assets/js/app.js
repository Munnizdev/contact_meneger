$(function(){

    let search = localStorage.getItem('search') || '';
    let order = localStorage.getItem('order') || 'created_at';
    let page = 1;
    let limit = 5;

    function load(){

        localStorage.setItem('search',$('#search').val());
        localStorage.setItem('order',$('#order').val());

        $.get('api.php',{
            action:'list',
            search:$('#search').val(),
            order:$('#order').val(),
            page:page,
            limit: limit
        },function(res){

            let totalPages = Math.ceil(res.total / limit);

            let html="<ul class='list-group'>";

            res.data.forEach(c=>{
                // Corrige caminho da foto para uploads/ no front
                let photoHtml = c.photo 
                    ? `<img src="uploads/${c.photo}" class="img-thumbnail rounded-circle me-2" style="width:50px;height:50px;">`
                    : `<i class="bi bi-person-circle fs-2 text-secondary me-2"></i>`;

                html+=`
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        ${photoHtml}
                        <div>
                            <strong>${c.name}</strong><br>
                            ${c.email} | ${c.phone}
                        </div>
                    </div>
                    <div>
                        <button onclick="edit(${c.id},'${c.name}','${c.email}','${c.phone}','${c.birth_date || ''}','${c.photo || ''}')"
                        class="btn btn-warning btn-sm me-1">Editar</button>

                        <button onclick="del(${c.id})"
                        class="btn btn-danger btn-sm">Excluir</button>
                    </div>
                </li>`;
            });

            html+="</ul>";

            // Paginação básica
            if(totalPages > 1){
                html += `<nav><ul class="pagination mt-2">`;
                html += `<li class="page-item ${page<=1?'disabled':''}"><a class="page-link" href="#" onclick="changePage(${page-1})">Anterior</a></li>`;
                for(let p=1;p<=totalPages;p++){
                    html += `<li class="page-item ${page===p?'active':''}"><a class="page-link" href="#" onclick="changePage(${p})">${p}</a></li>`;
                }
                html += `<li class="page-item ${page>=totalPages?'disabled':''}"><a class="page-link" href="#" onclick="changePage(${page+1})">Próximo</a></li>`;
                html += `</ul></nav>`;
            }

            $('#contactList').html(html);

        },'json');
    }

    load();

    // Função para mudar página
    window.changePage = function(p){
        page = p;
        load();
    }

    // CADASTRAR / ATUALIZAR
    $('#contactForm').submit(function(e){
        e.preventDefault();

        let formData = new FormData(this);
        let id = $('#id').val();
        let url = id ? 'api.php?action=update' : 'api.php?action=create';

        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response){
                if(response.success){
                    alert('Contato salvo com sucesso!');
                    $('#contactForm')[0].reset();
                    $('#id').val('');
                    load();
                } else if(response.error){
                    alert('Erro: ' + response.error);
                }
            },
            error: function(xhr, status, error){
                alert('Erro ao processar requisição: ' + error);
            }
        });
    });

    // BUSCA E ORDEM
    $('#search,#order').on('change keyup', load);

});

// EDITAR
function edit(id,name,email,phone,birth,photo){
    $('#id').val(id);
    $('input[name=name]').val(name);
    $('input[name=email]').val(email);
    $('input[name=phone]').val(phone);
    $('input[name=birth_date]').val(birth || '');
    $('input[name=photo]').val(''); // limpa input para upload
}

// EXCLUIR
function del(id){
    if(confirm('Deseja excluir?')){
        $.post('api.php?action=delete',{id:id},function(response){
            if(response.success){
                alert('Contato excluído com sucesso!');
                $('#contactForm')[0].reset();
                $('#id').val('');
                load();
            } else if(response.error){
                alert('Erro: ' + response.error);
            }
        }, 'json');
    }
}