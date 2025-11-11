<div>
    <form wire:submit.prevent='store'>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Nome</label>
    <input type="nome" wire:model='nome' class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
    @error('nome') <span class="text-danger">{{ $message }}</span>@enderror
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Quantidade</label>
    <input type="quantidade" wire:model='quantidade' class="form-control" id="exampleInputPassword1">
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Valor</label>
    <input type="valor" wire:model='valor' class="form-control" id="exampleInputPassword1">
  </div>

    <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">descricao</label>
    <input type="descricao" wire:model='descricao' class="form-control" id="exampleInputPassword1">
  </div>

    <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">preco</label>
    <input type="preco" wire:model='preco' class="form-control" id="exampleInputPassword1">
  </div>

    <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">quantidade_minima</label>
    <input type="quantidade_minima" wire:model='quantidade_minima' class="form-control" id="exampleInputPassword1">
  </div>




  <div class="mb-3 form-check">
    <input type="checkbox" class="form-check-input" id="exampleCheck1">
    <label class="form-check-label" for="exampleCheck1">Check me out</label>
  </div>
  <button type="submit" class="btn btn-primary">Submit</button>
  </form>
</div>
