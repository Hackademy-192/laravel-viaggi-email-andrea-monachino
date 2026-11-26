<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PublicController extends Controller
{
    private $articles = [
        [
            'id' => 1,
            'title' => 'Documenti di viaggio: la checklist da controllare prima di partire',
            'subtitle' => 'Passaporto, visti e tessera sanitaria: cosa verificare per non restare bloccati in aeroporto.',
            'category' => 'Consigli pratici',
            'detail' => "Una scadenza dimenticata può rovinare la partenza meglio di qualsiasi ritardo. Prima di prenotare controlla la validità del passaporto (molti paesi chiedono almeno sei mesi residui), verifica se serve un visto o un'autorizzazione elettronica e porta con te la tessera sanitaria europea per i viaggi nell'UE. Una copia digitale dei documenti, salvata sul telefono e in una mail, ti salverà in caso di smarrimento.",
            'img' => '/media/article-1.svg',
        ],
        [
            'id' => 2,
            'title' => 'Viaggiare lento: cinque itinerari in treno attraverso l\'Europa',
            'subtitle' => 'Paesaggi dal finestrino, meno stress e un\'impronta più leggera sul pianeta.',
            'category' => 'Ispirazione',
            'detail' => 'Il treno trasforma lo spostamento in parte del viaggio. Dalle Alpi svizzere alla costa portoghese, abbiamo selezionato cinque tratte panoramiche che si possono combinare con un pass ferroviario: si parte la mattina con un caffè in stazione e si arriva in centro città senza code ai controlli. Il segreto è prenotare con anticipo i posti a sedere sulle linee più richieste.',
            'img' => '/media/article-2.svg',
        ],
        [
            'id' => 3,
            'title' => 'La valigia perfetta per un weekend: il metodo dei 3-2-1',
            'subtitle' => 'Tre magliette, due pantaloni, un paio di scarpe: come partire leggeri senza rinunce.',
            'category' => 'Bagagli',
            'detail' => 'Per due o tre giorni fuori casa basta un bagaglio a mano ben organizzato. Il metodo 3-2-1 aiuta a scegliere capi abbinabili tra loro, mentre i cubi organizer tengono tutto in ordine e fanno risparmiare spazio. Liquidi in flaconi da viaggio, un caricabatterie unico per tutti i dispositivi e una borsa ripiegabile per i souvenir completano il kit.',
            'img' => '/media/article-3.svg',
        ],
        [
            'id' => 4,
            'title' => 'Lavorare in viaggio: come scegliere la meta giusta',
            'subtitle' => 'Connessione, fuso orario e costo della vita: i criteri per una workation riuscita.',
            'category' => 'Lifestyle',
            'detail' => 'Una settimana di lavoro da remoto in una città nuova può ricaricare più di una vacanza, a patto di scegliere bene. Conviene restare entro due o tre ore di fuso rispetto al team, cercare alloggi con recensioni sulla velocità del Wi-Fi e informarsi sugli spazi di coworking in zona. E soprattutto: fissare orari precisi per staccare e godersi il posto.',
            'img' => '/media/article-4.svg',
        ],
    ];

    private $travels = [
        [
            'id' => 1,
            'title' => 'Lisbona, Portogallo',
            'subtitle' => 'Tram gialli, belvedere sul Tago e profumo di pastéis de nata a ogni angolo.',
            'details' => "Volo diretto da Torino Caselle per Lisbona e 4 giorni e 3 notti in un guesthouse nel quartiere dell'Alfama, colazione inclusa. Nel pacchetto c'è la Lisboa Card per tram, funicolari e musei. Giorno 1 - Arrivo e tramonto al Miradouro da Senhora do Monte. Giorno 2 - Tram 28, Castello di São Jorge e serata di fado. Giorno 3 - Belém: torre, monastero dos Jerónimos e pasticceria storica. Giorno 4 - Mattinata al LX Factory e rientro a Torino.",
            'price' => 450,
            'img' => '/media/travel-1.svg',
        ],
        [
            'id' => 2,
            'title' => 'Sardegna, Golfo di Orosei',
            'subtitle' => 'Calette raggiungibili solo via mare, acqua cristallina e sentieri a picco sulla costa.',
            'details' => 'Volo da Torino per Olbia e auto a noleggio inclusa per tutta la durata del soggiorno: 6 giorni e 5 notti in un agriturismo a Cala Gonone con mezza pensione. Giorno 1 - Arrivo e cena con prodotti tipici. Giorno 2 - Escursione in gommone a Cala Luna e Cala Mariolu. Giorno 3 - Trekking guidato verso Cala Goloritzé. Giorno 4 - Grotta del Bue Marino e pomeriggio in spiaggia. Giorno 5 - Giornata libera tra Orosei e Dorgali. Giorno 6 - Rientro a Torino.',
            'price' => 690,
            'img' => '/media/travel-2.svg',
        ],
        [
            'id' => 3,
            'title' => 'Valle d\'Aosta, Gran Paradiso',
            'subtitle' => 'Stambecchi, laghi alpini e rifugi dove fermarsi per una polenta concia.',
            'details' => "Partenza in treno da Torino Porta Nuova per Aosta e transfer in navetta fino a Cogne. Soggiorno di 4 giorni e 3 notti in un hotel di montagna con spa e mezza pensione. Giorno 1 - Arrivo e passeggiata nei prati di Sant'Orso. Giorno 2 - Escursione con guida alle cascate di Lillaz. Giorno 3 - Sentiero verso il rifugio Vittorio Sella per avvistare gli stambecchi. Giorno 4 - Mattinata in spa e rientro a Torino.",
            'price' => 520,
            'img' => '/media/travel-3.svg',
        ],
        [
            'id' => 4,
            'title' => 'Matera, Italia',
            'subtitle' => 'I Sassi illuminati di sera, chiese rupestri e una storia lunga novemila anni.',
            'details' => 'Volo da Torino per Bari e transfer in bus fino a Matera. Soggiorno di 3 giorni e 2 notti in un albergo diffuso scavato nella roccia, nel cuore del Sasso Caveoso. Giorno 1 - Arrivo e visita serale ai Sassi illuminati. Giorno 2 - Tour guidato delle chiese rupestri e della Casa Grotta, pranzo con pane di Matera e peperoni cruschi. Giorno 3 - Belvedere della Murgia al mattino e rientro a Torino.',
            'price' => 340,
            'img' => '/media/travel-4.svg',
        ],
    ];

    public function homepage()
    {
        return view('welcome', ['articles' => $this->articles]);
    }

    public function show($id)
    {
        foreach ($this->articles as $article) {
            if ($article['id'] == $id) {
                return view('article.show', ['article' => $article]);
            }
        }

        abort(404);
    }

    public function index()
    {
        return view('travels.index', ['travels' => $this->travels]);
    }

    public function trip($id)
    {
        foreach ($this->travels as $travel) {
            if ($travel['id'] == $id) {
                return view('travels.trip', ['travel' => $travel]);
            }
        }

        abort(404);
    }

    public function info()
    {
        return view('info');
    }

    public function send_email(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email'],
            'description' => ['required', 'string', 'max:2000'],
        ], [
            'username.required' => 'Inserisci il tuo nome.',
            'username.max' => 'Il nome può avere al massimo 100 caratteri.',
            'email.required' => 'Inserisci la tua email.',
            'email.email' => 'Inserisci un indirizzo email valido.',
            'description.required' => 'Scrivici quale destinazione ti interessa.',
            'description.max' => 'La richiesta può avere al massimo 2000 caratteri.',
        ]);

        Mail::to('preventivi@altrove-viaggi.it')
            ->send(new ContactMail($data['username'], $data['email'], $data['description']));

        return redirect(route('thank_you'))->with('status', 'La tua richiesta di preventivo è stata inviata correttamente, verrai ricontattato entro 48h!');
    }

    public function thank_you()
    {
        return view('mail.thank-you');
    }
}
