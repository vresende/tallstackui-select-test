<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">
                <h2 class="text-2xl font-bold mb-6">Teste de Múltiplos Selects com wire:key</h2>
                
                <div class="space-y-6">
                    <!-- Select 1 -->
                    <div>
                        <x-select.styled 
                            label="Selecione uma fruta"
                            wire:model.live="select1"
                            wire:key="select-fruits"
                            :options="['Maçã', 'Banana', 'Laranja', 'Uva', 'Melancia']"
                            placeholder="Escolha uma fruta"
                        />
                        @if($select1)
                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                                Selecionado: {{ $select1 }}
                            </p>
                        @endif
                    </div>

                    <!-- Select 2 -->
                    <div>
                        <x-select.styled 
                            label="Selecione uma cor"
                            wire:model.live="select2"
                            wire:key="select-colors"
                            :options="['Vermelho', 'Azul', 'Verde', 'Amarelo', 'Roxo']"
                            placeholder="Escolha uma cor"
                        />
                        @if($select2)
                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                                Selecionado: {{ $select2 }}
                            </p>
                        @endif
                    </div>

                    <!-- Select 3 -->
                    <div>
                        <x-select.styled 
                            label="Selecione um animal"
                            wire:model.live="select3"
                            wire:key="select-animals"
                            :options="['Cachorro', 'Gato', 'Pássaro', 'Peixe', 'Hamster']"
                            placeholder="Escolha um animal"
                        />
                        @if($select3)
                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                                Selecionado: {{ $select3 }}
                            </p>
                        @endif
                    </div>

                    <!-- Resultado -->
                    <div class="mt-8 p-4 bg-gray-100 dark:bg-gray-700 rounded-lg">
                        <h3 class="font-bold mb-2">Valores Selecionados:</h3>
                        <ul class="list-disc list-inside space-y-1">
                            <li>Fruta: {{ $select1 ?? 'Nenhuma' }}</li>
                            <li>Cor: {{ $select2 ?? 'Nenhuma' }}</li>
                            <li>Animal: {{ $select3 ?? 'Nenhum' }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
