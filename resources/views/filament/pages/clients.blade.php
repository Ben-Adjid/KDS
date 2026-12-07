<x-filament-panels::page>
    @php $clients = $this->getClients(); @endphp

    @if ($clients->isEmpty())
        <p class="text-base">Aucun client pour l'instant. Les clients apparaissent dès la première commande.</p>
    @else
        <div class="overflow-x-auto rounded-lg border border-gray-200">
            <table class="w-full text-left text-base">
                <caption class="sr-only">Clients regroupés à partir des commandes</caption>
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-4 py-2 font-semibold">Nom</th>
                        <th scope="col" class="px-4 py-2 font-semibold">Téléphone</th>
                        <th scope="col" class="px-4 py-2 font-semibold">E-mail</th>
                        <th scope="col" class="px-4 py-2 font-semibold">Commandes</th>
                        <th scope="col" class="px-4 py-2 font-semibold">Dernière commande</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($clients as $client)
                        <tr class="border-t border-gray-200">
                            <td class="px-4 py-2">{{ $client->nom }}</td>
                            <td class="px-4 py-2">{{ $client->telephone }}</td>
                            <td class="px-4 py-2">{{ $client->email ?? '—' }}</td>
                            <td class="px-4 py-2">{{ $client->nombre }}</td>
                            <td class="px-4 py-2">{{ \Illuminate\Support\Carbon::parse($client->derniere)->format('d/m/Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            <x-filament::pagination :paginator="$clients" />
        </div>
    @endif
</x-filament-panels::page>
