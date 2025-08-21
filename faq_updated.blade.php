@include('trocaDeMenu')
@extends(current($layout))
@section('content')

<style>
  /* Estilos base inspirados no código de empresas */
  .header-titulo {
    display: flex;
    margin-bottom: 1em;
  }

  .card-with-search {
    width: 100%;
    height: 68px;
    padding-top: 40px;
    padding-bottom: 40px;
    padding-left: 20px;
    padding-right: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-weight: 400;
    background: #F9FAFD;
    box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);
    border-radius: 10px;
    margin-bottom: 40px;
  }

  .title-search {
    font-size: 1.875rem;
    margin: 0;
    color: #5E596C;
  }

  #input-search {
    width: 222px;
    height: 39px;
    border: 1px solid #000000;
    box-shadow: inset 0px 2px 2px rgba(0, 0, 0, 0.25);
    border-radius: 5px;
    padding-left: 8px;
  }

  .div-input-search {
    display: flex;
    gap: 12px;
  }

  .btn-create {
    width: 5.81rem;
    height: 2.44rem;
    background: #675DD8;
    border-radius: 5px;
    border: none;
    font-size: 1.2em;
    line-height: 1.5rem;
    color: white;
    transition: background-color 0.3s ease;
  }

  .btn-create:hover {
    background: #5a4fd8;
  }

  .card-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 30px;
    margin-top: 30px;
  }

  .cards {
    flex: 1;
    overflow: hidden;
    background: #F9FAFD;
    box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);
    border-radius: 10px;
    padding: 25px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .cards:hover {
    transform: translateY(-5px);
    box-shadow: 0px 8px 8px rgba(0, 0, 0, 0.3);
  }

  .title-cards {
    font-size: 1.125rem;
    font-weight: 600;
    color: #5E596C;
    margin-bottom: 15px;
    line-height: 1.4;
  }

  .card-description {
    color: #6F6B7C;
    font-size: 0.9rem;
    line-height: 1.5;
    margin-bottom: 15px;
  }

  .card-meta {
    display: flex;
    align-items: center;
    color: #706B7D;
    font-size: 0.85rem;
    margin-bottom: 20px;
  }

  .card-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
  }

  .btn-action {
    padding: 8px 16px;
    border-radius: 5px;
    border: none;
    font-size: 0.85rem;
    font-weight: 500;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.3s ease;
  }

  .btn-primary-custom {
    background: #437ADE;
    color: white;
  }

  .btn-primary-custom:hover {
    background: #3a6bc7;
    color: white;
  }

  .btn-secondary-custom {
    background: #F9FAFD;
    color: #706B7D;
    border: 1px solid #E0E0E0;
  }

  .btn-secondary-custom:hover {
    background: #E8E9F0;
    color: #5E596C;
  }

  .badge-custom {
    background: #675DD8;
    color: white;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 500;
  }

  .badge-public {
    background: #28C76F;
  }

  .badge-private {
    background: #EA5455;
  }

  .search-section {
    background: #F9FAFD;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);
    margin-bottom: 30px;
  }

  .search-form {
    display: flex;
    gap: 15px;
    align-items: center;
    flex-wrap: wrap;
  }

  .search-input {
    flex: 1;
    min-width: 250px;
    height: 45px;
    border: 1px solid #E0E0E0;
    border-radius: 5px;
    padding: 0 15px;
    font-size: 1rem;
  }

  .search-btn {
    background: #675DD8;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 5px;
    font-weight: 500;
    transition: background-color 0.3s ease;
  }

  .search-btn:hover {
    background: #5a4fd8;
  }

  .filters-section {
    display: flex;
    gap: 15px;
    align-items: center;
    flex-wrap: wrap;
    margin-top: 20px;
  }

  .filter-select {
    min-width: 200px;
    height: 45px;
    border: 1px solid #E0E0E0;
    border-radius: 5px;
    padding: 0 15px;
    background: white;
  }

  .modal-container {
    width: 488px;
    height: auto;
    position: relative;
    top: 10%;
    left: 32%;
    padding: 40px;
    background: #FFFFFF;
    box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);
    border-radius: 10px;
    backdrop-filter: brightness(60%);
    color: #437ADE;
  }

  .btn-close {
    position: absolute;
    width: 70px;
    height: 54px;
    top: -30px;
    right: -35px;
    opacity: 1;
    background: none;
    border: none;
  }

  .btn-close:hover {
    opacity: 1;
  }

  .modal-overlay {
    width: 100vw;
    height: 100vh;
    background-color: rgba(0, 0, 0, 0.6);
    position: fixed;
    top: 0;
    left: 0;
    margin: 0;
    padding: 0;
    display: none;
    z-index: 1000;
    backdrop-filter: blur(2px);
  }

  .btn-add {
    background: #437ADE;
    color: #FFFFFF;
    font-size: 18px;
    font-weight: 700;
    line-height: 22px;
    height: 45px;
    border: none;
    border-radius: 5px;
    transition: background-color 0.3s ease;
  }

  .btn-add:hover {
    background: #3a6bc7;
  }

  .title-modal {
    text-align: center;
    color: #5E596C;
    font-weight: bold;
    font-size: 24px;
    line-height: 28px;
    margin-bottom: 25px;
  }

  .input-modal {
    border: 1px solid #437ADE;
    border-radius: 5px;
    padding: 12px;
    margin-bottom: 15px;
    width: 100%;
    font-size: 14px;
  }

  .drop-zone {
    border: 2px dashed #437ADE;
    border-radius: 10px;
    padding: 30px;
    text-align: center;
    cursor: pointer;
    background: #F9FAFD;
    transition: all 0.3s ease;
  }

  .drop-zone:hover {
    border-color: #675DD8;
    background: #F0F2FF;
  }

  .drop-zone.dragover {
    border-color: #675DD8;
    background: #E8E9F0;
  }

  .icone-verificado svg {
    width: 1.5em;
    height: 1.5em;
    margin-left: 8px;
  }

  /* Responsividade */
  @media (max-width: 1300px) {
    .card-container {
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    }
  }

  @media (max-width: 1000px) {
    .card-with-search {
      flex-direction: column;
      height: auto;
      gap: 20px;
      padding: 20px;
    }

    .search-form {
      flex-direction: column;
      align-items: stretch;
    }

    .filters-section {
      flex-direction: column;
      align-items: stretch;
    }

    .modal-container {
      left: 50%;
      transform: translateX(-50%);
      width: 90%;
      max-width: 488px;
    }
  }

  @media (max-width: 600px) {
    .card-container {
      grid-template-columns: 1fr;
      gap: 20px;
    }

    .cards {
      padding: 20px;
    }

    .search-section {
      padding: 20px;
    }

    .title-search {
      font-size: 1.5rem;
    }

    .btn-create {
      width: 100%;
    }
  }
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<div class="container-xxl mt-3">
  <div class="wrap">

    <!-- Seção de busca e filtros -->
    <div class="search-section">
      <div class="header-titulo">
        <h1 class="title-search">{{ __('capacitacao.FAQ BTECH') }}</h1>
      </div>
      
      <p class="card-description">
        {{ __('capacitacao.Aqui você pode acessar FAQs que otimizam seu trabalho. Explore as melhores práticas, aprenda a usar a plataforma e automatize processos com tutoriais práticos.') }}
      </p>

      <form id="searchForm" method="GET" action="{{ route('faq.index') }}" class="search-form">
        <input type="search" name="search" placeholder="{{ __('capacitacao.Digite para encontrar FAQs') }}" 
               class="search-input" value="{{ $search ?? '' }}" />
        <button type="submit" class="search-btn">
          <i class="ti ti-search"></i> {{ __('capacitacao.Buscar') }}
        </button>
      </form>

      <div class="filters-section">
        <div class="div-input-search">
          @can('faq-ver-categorias')
          <button id="categoriasExistentesBtn" class="btn-secondary-custom btn-action">
            {{ __('capacitacao.Categorias Existentes') }}
          </button>
          @endcan
          
          @can('faq-criar-categorias')
          <button type="button" class="btn-create" data-bs-toggle="modal" data-bs-target="#createCategoryModal">
            {{ __('capacitacao.Criar Nova Categoria') }}
          </button>
          @endcan
          
          @can('faq-adicionar-documento')
          <button type="button" class="btn-create" data-bs-toggle="modal" data-bs-target="#createDocumentModal">
            {{ __('capacitacao.Adicionar FAQ') }}
          </button>
          @endcan
        </div>

        <form id="filterForm" method="GET" action="{{ route('faq.index') }}" class="filtro-global-formulario">
          <select id="select2_course_select" class="filter-select" name="categoria" onchange="document.getElementById('filterForm').submit();">
            <option value="">{{ __('capacitacao.Todas as Categorias') }}</option>
            <option value="publicas" {{ $categoriaId == 'publicas' ? 'selected' : '' }}>{{ __('capacitacao.FAQs Públicas') }}</option>
            <option value="privadas" {{ $categoriaId == 'privadas' ? 'selected' : '' }}> {{ __('capacitacao.FAQs Privadas') }}</option>
            <optgroup label="{{ __('capacitacao.Categorias Globais') }}">
              @foreach($categoriasGlobais as $categoria)
                <option value="{{ $categoria->id }}" {{ $categoriaId == $categoria->id ? 'selected' : '' }}>{{ $categoria->nome }}</option>
              @endforeach
            </optgroup>
            <optgroup label="{{ __('capacitacao.Categorias da Obra') }}">
              @foreach($categoriasObra as $categoria)
                <option value="{{ $categoria->id }}" {{ $categoriaId == $categoria->id ? 'selected' : '' }}>{{ $categoria->nome }}</option>
              @endforeach
            </optgroup>
          </select>
          <input type="hidden" name="search" value="{{ $search ?? '' }}">
        </form>
      </div>
    </div>

    <!-- Container de cards -->
    <div class="card-container" id="documentList">
      @foreach($documentos as $documento)
        @if(isset($documento) && !empty($documento->id))
          <div class="cards">
            <div class="card-header">
              <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="d-flex flex-wrap gap-2">
                  @foreach($documento->categorias as $categoria)
                    <span class="badge-custom">{{ $categoria->nome }}</span>
                  @endforeach
                </div>

                <div class="d-flex align-items-center gap-2">
                  @php
                    $publico = false;
                  @endphp

                  @foreach($documento->categorias as $categoria)
                    @if($categoria->documento_publico)
                      @php
                        $publico = true;
                      @endphp
                    @endif
                  @endforeach

                  @if($publico)
                    <span class="badge-public badge-custom">
                      <i class="ti ti-world"></i>
                    </span>
                  @else
                    <span class="badge-private badge-custom">
                      <i class="ti ti-lock"></i>
                    </span>
                  @endif

                  @canany(['faq-download', 'faq-visualizar', 'faq-verificar', 'faq-excluir'])
                  <div class="dropdown">
                    <button class="btn-secondary-custom btn-action" type="button" data-bs-toggle="dropdown">
                      <i class="ti ti-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu">
                      @can('faq-download')
                      <li>
                        <a class="dropdown-item" href="{{ route('faq.download', $documento->id) }}">
                          <i class="ti ti-download me-2"></i>
                          <span>{{ __('capacitacao.Download') }}</span>
                        </a>
                      </li>
                      @endcan
                      @can('faq-visualizar')
                      <li>
                        <a class="dropdown-item" href="{{ route('faq.visualizar', $documento->id) }}" target="_blank">
                          <i class="ti ti-eye me-2"></i>
                          <span>{{ __('capacitacao.Visualizar') }}</span>
                        </a>
                      </li>
                      @endcan
                      <li>
                        <button type="button" class="dropdown-item editFaqBtn" 
                          data-id="{{ $documento->id }}" 
                          data-titulo="{{ $documento->titulo }}" 
                          data-descricao="{{ $documento->descricao }}" 
                          data-tempo="{{ $documento->tempo_de_leitura }}" 
                          data-categorias="{{ implode(',', $documento->categorias->pluck('id')->toArray()) }}"
                          data-arquivo="{{ basename($documento->base_arquivo) }}">
                          <i class="ti ti-edit me-2"></i>
                          <span>{{ __('capacitacao.Editar') }}</span>
                        </button>
                      </li>
                      @can('faq-excluir')
                      <li>
                        <form action="{{ route('faq.destroy', $documento->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este FAQ?');" class="d-inline-block">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="dropdown-item text-danger">
                            <i class="ti ti-trash me-2"></i>
                            <span>{{ __('capacitacao.Excluir') }}</span>
                          </button>
                        </form>
                      </li>
                      @endcan
                    </ul>
                  </div>
                  @endcanany
                </div>
              </div>
            </div>

            <div class="card-body">
              <a class="title-cards" href="{{ route('faq.visualizar', $documento->id) }}" target="_blank">
                {{ $documento->titulo }}
                @if($documento->verificado)
                  <i class="icone-verificado">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#28C76F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                      <path d="M9 12l2 2l4 -4" />
                    </svg>
                  </i>
                @endif
              </a>
              
              <p class="card-description">{{ $documento->descricao }}</p>
              
              <div class="card-meta">
                <i class="ti ti-clock me-2"></i>
                {{ __('capacitacao.Tempo de leitura') }} {{ $documento->tempo_de_leitura }} min
              </div>

              <div class="card-actions">
                @can('faq-download')
                <a href="{{ route('faq.download', $documento->id) }}" class="btn-primary-custom btn-action">
                  <i class="ti ti-download"></i>
                  {{ __('capacitacao.Download') }}
                </a>
                @endcan
                
                @can('faq-visualizar')
                <a href="{{ route('faq.visualizar', $documento->id) }}" target="_blank" class="btn-secondary-custom btn-action">
                  <i class="ti ti-eye"></i>
                  {{ __('capacitacao.Visualizar') }}
                </a>
                @endcan
              </div>
            </div>
          </div>
        @endif
      @endforeach
    </div>

    <!-- Modal de criação de categoria -->
    <div class="modal fade" id="createCategoryModal" tabindex="-1" aria-labelledby="createCategoryModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header justify-content-center">
            <h3 class="modal-title text-center mt-3" id="createCategoryModalLabel">{{ __('capacitacao.Criar Nova Categoria') }}</h3>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form action="{{ route('categorias-faq.store') }}" method="POST">
              @csrf
              <div class="mb-3">
                <label for="nome" class="form-label">{{ __('capacitacao.Nome da Categoria') }}</label>
                <input type="text" class="input-modal" id="nome" name="nome" required>
              </div>
              <div class="mb-3">
                <label for="documento_publico" class="form-label">{{ __('capacitacao.Documento Público') }}</label>
                <select class="input-modal" id="documento_publico" name="documento_publico" required>
                  <option value="1">{{ __('capacitacao.Sim') }}</option>
                  <option value="0">{{ __('capacitacao.Não') }}</option>
                </select>
              </div>
              <button type="submit" class="btn-add btn w-100">{{ __('capacitacao.Criar Categoria') }}</button>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal de criação de documento -->
    <div class="modal fade" id="createDocumentModal" tabindex="-1" aria-labelledby="createDocumentModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header justify-content-center">
            <h3 class="modal-title text-center mt-3" id="createDocumentModalLabel">{{ __('capacitacao.Adicionar FAQ') }}</h3>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form id="documentForm" action="{{ route('faq.store') }}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="mb-3">
                <label for="categoria_documentos_id" class="form-label">{{ __('capacitacao.Categoria') }}</label>
                <div class="input-group mb-3">
                  <select class="input-modal" id="categoria_documentos_id">
                    @foreach(array_merge($categoriasGlobais->toArray(), $categoriasObra->toArray()) as $categoria)
                      <option value="{{ $categoria['id'] }}">{{ $categoria['nome'] }}</option>
                    @endforeach
                  </select>
                  <button class="btn-secondary-custom btn-action" type="button" id="addCategoriaBtn">{{ __('capacitacao.Adicionar') }}</button>
                </div>
                <div id="categoriasSelecionadas"></div>
              </div>
              <div class="mb-3">
                <label for="titulo" class="form-label">{{ __('capacitacao.Título') }}</label>
                <input type="text" class="input-modal" id="titulo" name="titulo" required>
              </div>
              <div class="mb-3">
                <label for="descricao" class="form-label">{{ __('capacitacao.Descrição') }}</label>
                <textarea class="input-modal" id="descricao" name="descricao" rows="3"></textarea>
              </div>
              <div class="mb-3">
                <label for="tempo_de_leitura" class="form-label">{{ __('capacitacao.Tempo de Leitura (minutos)') }}</label>
                <input type="number" class="input-modal" id="tempo_de_leitura" name="tempo_de_leitura" required>
              </div>
              <div class="mb-3">
                <label for="base_arquivo" class="form-label">{{ __('capacitacao.Documento') }}</label>
                <div id="dropZone" class="drop-zone">
                  <input type="file" class="form-control" id="base_arquivo" name="base_arquivo" style="display: none;" required>
                  <i class="ti ti-upload" style="font-size: 48px; color: #437ADE;"></i>
                  <p class="mt-2">{{ __('capacitacao.Arraste e solte o arquivo aqui ou clique para selecionar') }}</p>
                </div>
              </div>
              <input type="hidden" name="categoria_documentos_id" id="categoriaDocumentosInput">
              <div class="d-flex justify-content-end">
                <button type="submit" class="btn-add btn">{{ __('capacitacao.Adicionar FAQ') }}</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal para exibir categorias -->
    <div class="modal fade" id="categoriasModal" tabindex="-1" aria-labelledby="categoriasModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header justify-content-center">
            <h3 class="modal-title text-center mt-3" id="categoriasModalLabel">{{ __('capacitacao.Categorias Existentes') }}</h3>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <ul id="categoriasList" class="list-group">
            </ul>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal de edição -->
    <div class="modal fade" id="editFaqModal" tabindex="-1" aria-labelledby="editFaqModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header justify-content-center">
            <h3 class="modal-title text-center mt-3" id="editFaqModalLabel">{{ __('capacitacao.Editar FAQ') }}</h3>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form id="editFaqForm" method="POST" enctype="multipart/form-data">
              @csrf
              @method('PATCH')
              <div class="mb-3">
                <label for="editTitulo" class="form-label">{{ __('capacitacao.Título') }}</label>
                <input type="text" class="input-modal" id="editTitulo" name="titulo" required>
              </div>
              <div class="mb-3">
                <label for="editDescricao" class="form-label">{{ __('capacitacao.Descrição') }}</label>
                <textarea class="input-modal" id="editDescricao" name="descricao" rows="3"></textarea>
              </div>
              <div class="mb-3">
                <label for="editTempoLeitura" class="form-label">{{ __('capacitacao.Tempo de Leitura (minutos)') }}</label>
                <input type="number" class="input-modal" id="editTempoLeitura" name="tempo_de_leitura" required>
              </div>
              <div class="mb-3">
                <label for="editCategoriasSelect" class="form-label">{{ __('capacitacao.Categorias') }}</label>
                <div class="input-group mb-3">
                  <select class="input-modal" id="editCategoriasSelect">
                    @foreach(array_merge($categoriasGlobais->toArray(), $categoriasObra->toArray()) as $categoria)
                      <option value="{{ $categoria['id'] }}">{{ $categoria['nome'] }}</option>
                    @endforeach
                  </select>
                  <button class="btn-secondary-custom btn-action" type="button" id="addEditCategoriaBtn">{{ __('capacitacao.Adicionar') }}</button>
                </div>
                <div id="editCategoriasSelecionadas" class="mt-2"></div>
                <input type="hidden" name="categoria_documentos_id" id="editCategoriaDocumentosInput">
              </div>
              <div class="mb-3">
                <label for="editArquivo" class="form-label">{{ __('capacitacao.Arquivo') }}</label>
                <p id="currentFile" class="text-muted mb-2" style="font-style: italic;"></p>
                <input type="file" class="input-modal" id="editArquivo" name="base_arquivo">
              </div>
              <div class="d-flex justify-content-end">
                <button type="submit" class="btn-add btn">{{ __('visualizador.Salvar Alterações') }}</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    $('#select2_course_select').select2();

    $('#searchForm').on('submit', function(e) {
        e.preventDefault();
        fetchDocuments();
    });

    $('#select2_course_select').on('change', function() {
        fetchDocuments();
    });

    function fetchDocuments() {
        const search = $('input[name="search"]').val();
        const categoria = $('#select2_course_select').val();

        $.ajax({
            url: "{{ route('faq.index') }}",
            type: 'GET',
            data: {
                search: search,
                categoria: categoria,
                ajax: 1
            },
            success: function(data) {
                $('#documentList').empty();
                data.forEach(function(documento) {
                    if (documento && documento.id) {
                        let categorias = '';
                        if (documento.categorias) {
                            documento.categorias.forEach(function(categoria) {
                                categorias += `<span class="badge-custom">${categoria.nome}</span>`;
                            });
                        }

                        const downloadUrl = `/faq/download/${documento.id}`;
                        const visualizarUrl = `/faq/visualizar/${documento.id}`;

                        $('#documentList').append(`
                            <div class="cards">
                                <div class="card-header">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div class="d-flex flex-wrap gap-2">
                                            ${categorias}
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge-public badge-custom">
                                                <i class="ti ti-world"></i>
                                            </span>
                                            <div class="dropdown">
                                                <button class="btn-secondary-custom btn-action" type="button" data-bs-toggle="dropdown">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a class="dropdown-item" href="${downloadUrl}">
                                                            <i class="ti ti-download me-2"></i>
                                                            <span>{{ __('capacitacao.Download') }}</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="${visualizarUrl}" target="_blank">
                                                            <i class="ti ti-eye me-2"></i>
                                                            <span>{{ __('capacitacao.Visualizar') }}</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <a class="title-cards" href="${visualizarUrl}" target="_blank">${documento.titulo}</a>
                                    <p class="card-description">${documento.descricao}</p>
                                    <div class="card-meta">
                                        <i class="ti ti-clock me-2"></i>
                                        {{ __('capacitacao.Tempo de leitura') }} ${documento.tempo_de_leitura} min
                                    </div>
                                    <div class="card-actions">
                                        <a href="${downloadUrl}" class="btn-primary-custom btn-action">
                                            <i class="ti ti-download"></i>
                                            {{ __('capacitacao.Download') }}
                                        </a>
                                        <a href="${visualizarUrl}" target="_blank" class="btn-secondary-custom btn-action">
                                            <i class="ti ti-eye"></i>
                                            {{ __('capacitacao.Visualizar') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        `);
                    }
                });
            }
        });
    }

    // Resto do JavaScript permanece o mesmo...
    const addCategoriaBtn = document.getElementById('addCategoriaBtn');
    const categoriaSelect = document.getElementById('categoria_documentos_id');
    const categoriasSelecionadas = document.getElementById('categoriasSelecionadas');
    const categoriaDocumentosInput = document.getElementById('categoriaDocumentosInput');

    let categorias = [];

    addCategoriaBtn.addEventListener('click', function() {
        const selectedOption = categoriaSelect.options[categoriaSelect.selectedIndex];
        if (categorias.includes(selectedOption.value)) {
            return;
        }

        categorias.push(selectedOption.value);

        const span = document.createElement('span');
        span.className = 'badge-custom mt-3 m-1';
        span.innerText = selectedOption.text;

        const removeBtn = document.createElement('button');
        removeBtn.className = 'btn btn-sm btn-danger ti ti-x ms-2';
        removeBtn.type = 'button';
        removeBtn.addEventListener('click', function() {
            categorias = categorias.filter(categoria => categoria !== selectedOption.value);
            span.remove();
            categoriaDocumentosInput.value = categorias.join(',');
        });

        span.appendChild(removeBtn);
        categoriasSelecionadas.appendChild(span);

        categoriaDocumentosInput.value = categorias.join(',');
    });

    // Função de arrastar e soltar
    const dropZone = document.getElementById('dropZone');
    const baseArquivoInput = document.getElementById('base_arquivo');

    dropZone.addEventListener('dragover', function(e) {
        e.preventDefault();
        dropZone.classList.add('dragover');
    });

    dropZone.addEventListener('dragleave', function() {
        dropZone.classList.remove('dragover');
    });

    dropZone.addEventListener('drop', function(e) {
        e.preventDefault();
        dropZone.classList.remove('dragover');
        const files = e.dataTransfer.files;
        if (files.length) {
            baseArquivoInput.files = files;
            dropZone.querySelector('p').innerText = files[0].name;
        }
    });

    dropZone.addEventListener('click', function() {
        baseArquivoInput.click();
    });

    baseArquivoInput.addEventListener('change', function() {
        if (baseArquivoInput.files.length) {
            dropZone.querySelector('p').innerText = baseArquivoInput.files[0].name;
        } else {
            dropZone.querySelector('p').innerText = "{{ __('capacitacao.Arraste e solte o arquivo aqui ou clique para selecionar') }}";
        }
    });

    $('#documentForm').on('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);

        $.ajax({
            url: "{{ route('faq.store') }}",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                location.reload();
            },
            error: function(xhr, status, error) {
                console.error('Erro no upload:', error);
            }
        });
    });

    $('#categoriasExistentesBtn').click(function() {
        fetchCategorias();
        $('#categoriasModal').modal('show');
    });

    function fetchCategorias() {
        $.ajax({
            url: "{{ route('categorias-faq.list') }}",
            type: 'GET',
            success: function(data) {
                $('#categoriasList').empty();
                data.forEach(function(categoria) {
                    let icon = categoria.documento_publico ? '<span class="badge-public badge-custom"><i class="ti ti-world"></i></span>' : '<span class="badge-private badge-custom"><i class="ti ti-lock"></i></span>';
                    $('#categoriasList').append(`
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                ${icon} <span class="ms-2">${categoria.nome}</span>
                            </div>
                            <span>
                            @can('faq-criar-categorias')
                                <button class="btn btn-warning btn-sm editCategoriaBtn" data-id="${categoria.id}" data-nome="${categoria.nome}" data-publico="${categoria.documento_publico}">{{ __('capacitacao.Editar') }}</button>
                                <button class="btn btn-danger btn-sm deleteCategoriaBtn" data-id="${categoria.id}">{{ __('planejamento.Remover') }}</button>
                            @endcan
                            </span>
                        </li>
                    `);
                });
                addEventListeners();
            },
            error: function(xhr, status, error) {
                console.error("{{ __('capacitacao.Erro ao buscar categorias:') }}", error);
            }
        });
    }

    function addEventListeners() {
        $('.editCategoriaBtn').click(function() {
            const id = $(this).data('id');
            const nome = $(this).data('nome');
            const publico = $(this).data('publico');
            const newNome = prompt("{{ __('capacitacao.Edite o nome da categoria:') }}", nome);
            const newPublico = confirm("{{ __('planejamento.Essa categoria é pública?') }}");
         
            if (newNome !== null && newPublico !== null) {
                $.ajax({
                    url: `{{ url('categorias-faq/update') }}/${id}`,
                    type: 'PATCH',
                    data: {
                        _token: '{{ csrf_token() }}',
                        nome: newNome,
                        documento_publico: newPublico ? 1 : 0
                    },
                    success: function() {
                        fetchCategorias();
                    }
                });
            }
        });

        $('.deleteCategoriaBtn').click(function() {
            const id = $(this).data('id');
            if (confirm("{{ __('capacitacao.Você tem certeza que deseja remover esta categoria?') }}")) {
                $.ajax({
                    url: `{{ url('categorias-faq/destroy') }}/${id}`,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function() {
                        fetchCategorias();
                    }
                });
            }
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const editFaqModal = new bootstrap.Modal(document.getElementById('editFaqModal'));
    const editFaqForm = document.getElementById('editFaqForm');
    const editTitulo = document.getElementById('editTitulo');
    const editDescricao = document.getElementById('editDescricao');
    const editTempoLeitura = document.getElementById('editTempoLeitura');
    const currentFileElement = document.getElementById('currentFile');
    const addEditCategoriaBtn = document.getElementById('addEditCategoriaBtn');
    const categoriaSelect = document.getElementById('editCategoriasSelect');
    const categoriasSelecionadas = document.getElementById('editCategoriasSelecionadas');
    const categoriaDocumentosInput = document.getElementById('editCategoriaDocumentosInput');

    if (!editFaqModal || !editFaqForm || !editTitulo || !editDescricao || !editTempoLeitura || !addEditCategoriaBtn || !categoriaSelect || !categoriasSelecionadas || !categoriaDocumentosInput) {
        console.error("{{ __('capacitacao.Erro: Algum elemento essencial não foi encontrado no DOM.') }}");
        return;
    }

    let categorias = [];

    document.querySelectorAll('.editFaqBtn').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            const titulo = this.getAttribute('data-titulo');
            const descricao = this.getAttribute('data-descricao');
            const tempo = this.getAttribute('data-tempo');
            const categoriasData = this.getAttribute('data-categorias');
            const arquivoAtual = this.getAttribute('data-arquivo');

            editTitulo.value = titulo || '';
            editDescricao.value = descricao || '';
            editTempoLeitura.value = tempo || '';

            currentFileElement.textContent = arquivoAtual
                ? `{{ __('capacitacao.Arquivo atual:') }} ${arquivoAtual}`
                : 'Nenhum arquivo enviado.';

            categorias = categoriasData ? categoriasData.split(',') : [];
            categoriasSelecionadas.innerHTML = '';

            categorias.forEach(categoriaId => {
                const categoriaOption = Array.from(categoriaSelect.options).find(option => option.value === categoriaId);
                if (categoriaOption) {
                    addCategoriaBadge(categoriaOption.value, categoriaOption.text);
                }
            });

            categoriaDocumentosInput.value = categorias.join(',');
            editFaqForm.action = `/faq/update/${id}`;
            editFaqModal.show();
        });
    });

    addEditCategoriaBtn.addEventListener('click', function () {
        const selectedOption = categoriaSelect.options[categoriaSelect.selectedIndex];
        if (!selectedOption || categorias.includes(selectedOption.value)) {
            return;
        }

        categorias.push(selectedOption.value);
        addCategoriaBadge(selectedOption.value, selectedOption.text);
        categoriaDocumentosInput.value = categorias.join(',');
    });

    function addCategoriaBadge(id, nome) {
        const span = document.createElement('span');
        span.className = 'badge-custom mt-2 me-2';
        span.innerText = nome;

        const removeBtn = document.createElement('button');
        removeBtn.className = 'btn btn-sm btn-danger ms-2';
        removeBtn.type = 'button';
        removeBtn.innerText = 'x';
        removeBtn.addEventListener('click', function () {
            categorias = categorias.filter(categoria => categoria !== id);
            span.remove();
            categoriaDocumentosInput.value = categorias.join(',');
        });

        span.appendChild(removeBtn);
        categoriasSelecionadas.appendChild(span);
    }
});
</script>
@endpush