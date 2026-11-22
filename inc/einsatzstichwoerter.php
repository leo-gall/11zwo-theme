<?php
/**
 * Fest im Code hinterlegte Einsatzstichwörter nach der Alarmierungs-
 * bekanntmachung (215-I-2279-A001, Anlage). Jeder zuweisbare Begriff heißt
 * "Stichwort Kategorie Schlagwort" (leere Teile entfallen), z. B.
 * "RD HILFE / SONSTIGE Sonstige Lotsenfahrt durch RD-Fahrzeuge"; das
 * Stichwort selbst ist die übergeordnete Gruppe.
 *
 * Die Taxonomie "einsatzstichwort" bleibt als Speicher (Zuordnung zum
 * Einsatz, Admin-Spalte, Archiv-URLs) erhalten, lässt sich im Backend aber
 * nicht mehr bearbeiten (siehe elfzwo_register_taxonomies()). Änderungen
 * erfolgen ausschließlich hier; elfzwo_sync_einsatzstichwoerter() gleicht
 * die Begriffe in der Datenbank beim nächsten Seitenaufruf an.
 */

if (!defined("ABSPATH")) {
    exit();
}

/** Stichwort => Liste aus array( Kategorie, Schlagwort ). */
function elfzwo_einsatzstichwoerter()
{
    return [
        "B 1" => [
            ["im Freien", "Brandgeruch"],
            ["im Freien", "Rauchentwicklung"],
            ["im Freien", "Freifläche klein (< 100 m²)"],
            ["im Freien", "Abfall-, Müll-, Papiercontainer"],
            ["im Freien", "Kleinbrand"],
            ["im Gebäude", "Nachschau"],
            ["Verkehr", "Motorrad"],
        ],
        "B 2" => [
            ["im Freien", "Wald, klein (< 1000 m²)"],
            ["im Freien", "Freifläche groß (> 100 m²)"],
            ["im Freien", "Bahndamm"],
            ["im Freien", "Bau-, Wohncontainer"],
            ["im Freien", "Gartenhütte, Schuppen"],
            ["im Gebäude", "Kamin"],
            ["im Gebäude", "überhitzter Ofen / Ölofen"],
            ["Verkehr", "PKW"],
            ["Verkehr", "PKW auf BAB"],
            ["Verkehr", "LKW / Bus innerorts"],
            ["Alarmstufenerhöhung", "auf B 2"],
        ],
        "B 2 PERSON" => [
            ["im Freien", "Bau-, Wohncontainer (Person in Gefahr)"],
            ["im Freien", "Gartenhütte / Schuppen (Person in Gefahr)"],
            ["im Freien", "Person"],
            ["Verkehr", "PKW (Person in Gefahr)"],
            ["Verkehr", "PKW auf BAB (Person in Gefahr)"],
            ["Alarmstufenerhöhung", "auf B 2 Person"],
        ],
        "B 3" => [
            ["im Freien", "am Gebäude"],
            ["im Gebäude", "Brandgeruch"],
            ["im Gebäude", "Dachstuhl"],
            ["im Gebäude", "Dehnfuge"],
            ["im Gebäude", "Garage"],
            ["im Gebäude", "Keller"],
            ["im Gebäude", "Rauchentwicklung"],
            ["im Gebäude", "Zimmer"],
            ["im Gebäude", "Berghütte"],
            ["Landwirtschaft", "Fahrzeug / Maschine"],
            ["Verkehr", "LKW / Bus außerorts"],
            ["Verkehr", "LKW / Bus auf BAB"],
            ["Alarmstufenerhöhung", "auf B 3"],
            ["im Gebäude", "überhitzter Heustock"],
        ],
        "B 3 PERSON" => [
            ["im Gebäude", "Dachstuhl (Person in Gefahr)"],
            ["im Gebäude", "Garage (Person in Gefahr)"],
            ["im Gebäude", "Keller (Person in Gefahr)"],
            ["im Gebäude", "Rauchentwicklung (Person in Gefahr)"],
            ["im Gebäude", "Zimmer (Person in Gefahr)"],
            ["Verkehr", "LKW (Person in Gefahr)"],
            ["Verkehr", "LKW auf BAB (Person in Gefahr)"],
            ["Alarmstufenerhöhung", "auf B 3 Person"],
        ],
        "B 4" => [
            ["im Gebäude", "ausgedehnt / hoch bis 6. OG"],
            ["im Gebäude", "Tiefgarage"],
            ["Gebäude hohe Personenzahl", "Wohnheim"],
            ["Gebäude hohe Personenzahl", "Behinderteneinrichtung"],
            ["Gebäude hohe Personenzahl", "Hochhaus ab 7. OG"],
            ["Gebäude hohe Personenzahl", "Supermarkt"],
            ["Gebäude hohe Personenzahl", "Kindergarten"],
            ["Gebäude hohe Personenzahl", "Kino"],
            ["Gebäude hohe Personenzahl", "Kirche"],
            ["Gebäude hohe Personenzahl", "Schule"],
            ["Gebäude hohe Personenzahl", "Theater"],
            ["Gebäude hohe Personenzahl", "Zirkus"],
            ["Gebäude hohe Personenzahl", "Hotel"],
            ["Gewerbe / Industrie", "Sägewerk / Schreinerei"],
            ["Gewerbe / Industrie", "Lagerhalle"],
            ["Gewerbe / Industrie", "Silo (kein Gefahrstoff)"],
            ["Gewerbe / Industrie", "große Höhe – Turm"],
            ["Gewerbe / Industrie", "große Höhe – Windrad"],
            ["Gewerbe / Industrie", "Industriegebäude"],
            ["Landwirtschaft", "Bauernhof"],
            ["Landwirtschaft", "Stall / Scheune"],
            ["Landwirtschaft", "Aussiedlerhof"],
            ["Alarmstufenerhöhung", "auf B 4"],
        ],
        "B 5" => [
            ["Gebäude hohe Personenzahl", "Pflege-/Altenheim"],
            ["Gebäude hohe Personenzahl", "Kaufhaus"],
            ["Gebäude hohe Personenzahl", "Krankenhaus"],
            ["Alarmstufenerhöhung", "auf B 5"],
        ],
        "B 6" => [["Alarmstufenerhöhung", "auf B 6"]],
        "B 7" => [["Alarmstufenerhöhung", "auf B 7"]],
        "B 8" => [["Alarmstufenerhöhung", "auf B 8"]],
        "B BMA" => [
            ["Meldeanlage", "Brandmeldeanlage"],
            ["Meldeanlage", "Rauchwarnmelder über Hausnotruf"],
            ["Meldeanlage", "Rauchwarnmelder"],
        ],
        "B BOOT" => [["Verkehr", "Boot / Yacht / Floß"]],
        "B ELEKTROANLAGE" => [["Gewerbe / Industrie", "Elektroanlage / Trafo"]],
        "B SCHIENENTUNNEL" => [
            ["Verkehr", "Zug im Tunnel"],
            ["Verkehr", "S-Bahn im Tunnel"],
            ["Verkehr", "U-Bahn im Tunnel"],
        ],
        "B SCHIFF" => [
            ["Verkehr", "Passagierschiff"],
            ["Verkehr", "Frachtschiff"],
        ],
        "B STRAßENTUNNEL" => [["Verkehr", "Tunnel"]],
        "B WALD" => [
            ["im Freien", "Wald groß (> 1000 m²)"],
            ["im Freien", "Bergwald"],
        ],
        "B ZUG" => [
            ["Verkehr", "Personenzug"],
            ["Verkehr", "Güterzug"],
            ["Verkehr", "Zug nur Lokomotive"],
            ["Verkehr", "Straßenbahn"],
            ["Verkehr", "U-Bahn im Freien"],
            ["Verkehr", "S-Bahn im Freien"],
        ],
        "THL AMOK FW" => [["Bombe / Amok", "Amoklage"]],
        "THL BELEUCHTUNG" => [["klein", "Einsatzstelle ausleuchten"]],
        "THL BOMBENDROHUNG" => [["Bombe / Amok", "Bombendrohung"]],
        "THL BOMBENFUND" => [["Bombe / Amok", "Bombenfund"]],
        "THL ERKUNDUNG" => [["klein", "Erkundung"]],
        "THL FIRST RESPONDER" => [["RD", "First Responder"]],
        "THL GEBÄUDEEINSTURZ" => [
            ["Einsturz / Umsturz", "Gebäude eingestürzt"],
        ],
        "THL GROßTIERRETTUNG" => [
            ["Tier", "Rettung Großtier (z. B. Kuh, Pferd)"],
        ],
        "THL HUBSCHRAUBERLANDUNG" => [
            ["Rettung", "Hubschrauberlandung sichern"],
        ],
        "THL P AUFZUG" => [["Rettung", "Aufzug öffnen akut"]],
        "THL P RETTUNG H / T" => [
            ["Absturz / Höhe", "Person droht zu springen"],
            ["Absturz / Höhe", "Person absturzgefährdet"],
            ["Absturz / Höhe", "Person in Höhe"],
            ["Absturz / Höhe", "Person aus Tiefe / Schacht"],
            ["Absturz / Höhe", "schwergewichtiger Patient"],
            ["Absturz / Höhe", "Person auf Windrad / Kran"],
            [
                "Absturz / Höhe",
                "Paraglider / Fallschirmspringer / Drachenflieger abgestürzt",
            ],
        ],
        "THL P STRAßENBAHN" => [
            ["VU", "Person unter Straßenbahn"],
            ["VU", "Straßenbahn"],
        ],
        "THL P STROM" => [["Rettung", "Person Stromunfall"]],
        "THL P U-BAHN" => [["VU", "Person unter U-Bahn"]],
        "THL P VERSCHÜTTET" => [
            ["Rettung", "Person verschüttet / Tiefbauunfall"],
            ["Rettung", "Person in Silo"],
        ],
        "THL P EINGESCHLOSSEN" => [
            ["Rettung", "Wohnung öffnen akut"],
            ["Rettung", "Fahrzeug öffnen akut"],
        ],
        "THL P ZUG" => [
            ["VU", "Person unter Zug"],
            ["VU", "Person unter S-Bahn"],
            ["VU", "Person vom Zug erfasst"],
        ],
        "THL RETTUNGSKORB" => [["RD", "Drehleiter"]],
        "THL 1" => [
            ["klein", "allgemein"],
            ["klein", "Baum auf Straße"],
            ["klein", "Baum auf Schiene"],
            ["klein", "Dach räumen"],
            ["klein", "Fahrzeug öffnen"],
            ["klein", "Fahrzeug sichern"],
            ["klein", "Wohnung öffnen"],
            ["klein", "Gebäude sichern"],
            ["klein", "Gegenstand / Teil sichern"],
            ["klein", "Straße reinigen"],
            ["klein", "Straße überschwemmt"],
            ["klein", "Wasser im Keller"],
            ["klein", "Wasser in Gebäude"],
            ["RD", "Unterstützung"],
            ["Rettung", "Personensuche"],
            ["VU", "mit Motorrad"],
            ["VU", "mit PKW"],
            ["Tier", "Insekten (Gefahr für Personen)"],
            ["Tier", "Rettung Kleintier"],
            ["Tier", "Bergung Kleintier"],
            ["Tier", "Bergung Großtier (z. B. Kuh, Pferd)"],
            ["Rettung", "Waldunfall ohne eingeklemmte Person"],
            ["klein", "Verkehrslenkung"],
        ],
        "THL 2" => [
            ["VU", "mehrere PKW"],
            ["VU", "LKW / Bus (leer), ohne eingeklemmte Personen"],
            ["VU", "eCall - ohne Spracherwiederung"],
        ],
        "THL 3" => [
            ["Rettung", "Person eingeklemmt (nicht VU)"],
            ["VU", "1 oder 2 PKW, Person eingeklemmt"],
            ["VU", "Bus (besetzt)"],
            ["Einsturz / Umsturz", "Gerüst umgestürzt"],
            ["Einsturz / Umsturz", "Stromleitungsmast umgestürzt"],
            ["Einsturz / Umsturz", "Kran umgestürzt"],
            ["Rettung", "Waldunfall mit eingeklemmter Person"],
        ],
        "THL 4" => [
            ["VU", "mehrere PKW, Personen eingeklemmt"],
            ["VU", "LKW / Bus (leer), Person eingeklemmt"],
        ],
        "THL 5" => [
            ["VU", "Massenkarambolage, Personen eingeklemmt"],
            ["VU", "Bus besetzt mit eingeklemmten Personen"],
            ["VU", "mehrere LKW mit eingeklemmten Personen"],
        ],
        "THL SCHIENE" => [
            ["klein", "Hilfeleistung Straßenbahn"],
            ["klein", "Hilfeleistung S-Bahn"],
            ["klein", "Hilfeleistung U-Bahn"],
        ],
        "THL WASSER" => [
            ["Wasser", "Bergung Sache / Leiche"],
            ["Wasser", "Rettung Tier"],
            ["Wasser", "Rettung Person"],
            ["Wasser", "Tauchereinsatz ohne Rettung"],
        ],
        "THL TRAGEHILFE" => [["RD", "Tragehilfe"]],
        "THL UNWETTER" => [
            ["Unwetter", "Baum / Ast droht zu fallen"],
            ["Unwetter", "Baum / Ast auf Fahrbahn"],
            ["Unwetter", "Baum / Ast auf Schiene"],
            ["Unwetter", "Baum / Ast auf Gebäude"],
            ["Unwetter", "Baum / Ast auf Stromleitung"],
            ["Unwetter", "Baum / Ast auf PKW / LKW"],
            ["Unwetter", "Baum umgestürzt"],
            ["Unwetter", "Bauteil / Gegenstand droht zu fallen"],
            ["Unwetter", "Gebäude sichern"],
            ["Unwetter", "Bauzaun sichern"],
            ["Unwetter", "Fahrbahn / Gehweg überschwemmt"],
            ["Unwetter", "Gebäude unter Wasser"],
            ["Unwetter", "Keller unter Wasser"],
            ["Unwetter", "Fahrzeug / sonstigen Gegenstand sichern"],
            ["Unwetter", "Erkundung nicht zeitkritisch"],
            ["Unwetter", "sonstiger Schaden"],
        ],
        "THL VU FLUGZEUG 1" => [
            ["Luft", "Notlandung"],
            ["Luft", "Ballon"],
            ["Luft", "Hubschrauber"],
            ["Luft", "Kleinflugzeug"],
        ],
        "THL VU FLUGZEUG 2" => [
            ["Luft", "Frachtflugzeug"],
            ["Luft", "Passagierflugzeug"],
            ["Luft", "Militärflugzeug"],
        ],
        "THL VU SCHIFF KOLLISION" => [
            ["Wasser", "Kollision Passagierschiff"],
            ["Wasser", "Kollision Frachtschiff"],
            ["Wasser", "Kollision Boot / Yacht / Floß"],
        ],
        "THL VU SCHIFF LECK" => [
            ["Wasser", "Schiff leck Passagierschiff"],
            ["Wasser", "Schiff leck Frachtschiff"],
        ],
        "THL VU ZUG" => [["VU", "Zug"]],
        "ABC 1" => [
            ["Geruch", "undefinierbarer Geruch"],
            ["Geruch", "Geruch nach Ammoniak"],
            ["Geruch", "Geruch nach Chlor"],
            ["Geruch", "Geruch nach Erdgas / Gas"],
        ],
        "ABC KRAFTSTOFF" => [
            ["Gefahrstoff", "auslaufender Kraftstoff (z. B. Benzin, Diesel)"],
        ],
        "ABC 2" => [
            ["Gefahrstoff", "verdächtiger Stoff"],
            ["Gefahrstoff", "undefinierbare Flüssigkeit"],
            ["Gefahrstoff", "undefinierbarer Gegenstand"],
            ["Gefahrstoff", "kleine Menge"],
            ["Gefahrstoff", "undefinierbares Pulver"],
            ["Gefahrstoff", "Gasaustritt im Freien"],
        ],
        "ABC 3" => [
            ["Gefahrstoff", "große Menge"],
            ["Gefahrstoff", "Gasaustritt brennbar"],
            ["Gefahrstoff", "Gasaustritt im Gebäude"],
        ],
        "ABC B ATOM" => [
            ["Gefahrstoff", "Brand Atom im Gebäude"],
            ["Gefahrstoff", "Brand Atom im Freien"],
            ["Gefahrstoff", "Brand Atom PKW / LKW"],
            ["Gefahrstoff", "Brand Atomkraftwerk (AKW)"],
        ],
        "ABC B" => [
            ["Gefahrstoff", "Brand Tankstelle"],
            ["Gefahrstoff", "Brand Biogasanlage"],
            ["Gefahrstoff", "Brand Raffinerie"],
            ["Gefahrstoff", "Brand Tanklager"],
            ["Gefahrstoff", "Brand Tankwagen"],
        ],
        "ABC B BIO / CHEMIE" => [
            ["Gefahrstoff", "Brand Bio im Gebäude"],
            ["Gefahrstoff", "Brand Bio im Freien"],
            ["Gefahrstoff", "Brand Bio PKW / LKW"],
            ["Gefahrstoff", "Brand Chemie im Gebäude"],
            ["Gefahrstoff", "Brand Chemie im Freien"],
            ["Gefahrstoff", "Brand Chemie Zug"],
            ["Gefahrstoff", "Brand Chemie LKW"],
        ],
        "ABC THL ATOM" => [
            ["Gefahrstoff", "THL Atom Austritt im Gebäude"],
            ["Gefahrstoff", "THL Atom Austritt im Freien"],
            ["Gefahrstoff", "THL Atom PKW / LKW"],
            ["Gefahrstoff", "THL VU Atom PKW / LKW"],
        ],
        "ABC THL BIO / CHEMIE" => [
            ["Gefahrstoff", "THL Bio Austritt im Freien"],
            ["Gefahrstoff", "THL Bio Austritt im Gebäude"],
            ["Gefahrstoff", "THL Bio PKW / LKW"],
            ["Gefahrstoff", "THL Chemie Austritt im Gebäude"],
            ["Gefahrstoff", "THL Chemie Austritt im Freien"],
            ["Gefahrstoff", "THL Chemie PKW / LKW"],
            ["Gefahrstoff", "THL VU Bio PKW / LKW"],
            ["Gefahrstoff", "THL VU Chemie PKW / LKW"],
            ["Gefahrstoff", "THL VU Chemie Zug"],
        ],
        "ABC EXPLOSION" => [["Gefahrstoff", "Explosion / Verpuffung"]],
        "ABC ÖL WASSER" => [
            ["Gefahrstoff", "Öl auf fließendem Gewässer"],
            ["Gefahrstoff", "Öl auf stehendem Gewässer"],
        ],
        "ABC ÖL LAND" => [
            ["Gefahrstoff", "undichter Heizöltank"],
            ["Gefahrstoff", "ausgedehnter Ölschaden"],
        ],
        "ABC GEFAHRSTOFFMELDEANLAGE" => [
            ["GMA", "Meldeanlage Ammoniak"],
            ["GMA", "Meldeanlage Chlor"],
            ["GMA", "Meldeanlage Stickstoff"],
            ["GMA", "Meldeanlage CO2"],
            ["GMA", "Meldeanlage Butan"],
            ["GMA", "Meldeanlage Propan"],
            ["GMA", "Meldeanlage undefiniert"],
        ],
        "RD 1" => [
            ["Bewusstsein", "Bewusstsein"],
            ["Atmung", "Atmung"],
            ["Herz/Kreislauf", "Herz/Kreislauf"],
            ["", "Schmerzen"],
            ["Neuro/Psych", "Neuro"],
            ["Neuro/Psych", "Psych"],
            ["Trauma", "Trauma"],
            ["Trauma", "Verkehrsunfall (VU) nur RD"],
            ["Kind", "(bis 12 Jahre) Erkrankt"],
            ["Kind", "(bis 12 Jahre) Trauma"],
            ["Kind", "Inkubator – Intensiv"],
            ["Kind", "Neugeborenen-Holdienst (NHD)"],
            ["Verlegung", "Verlegung – Notfalltransport mit RTW"],
            ["Sonstige", "Sonstiges Ereignis/Zustand"],
            ["Sonstige", "Sonstiges Ereignis/Zustand – Intoxikation"],
            ["Sonstige", "Sonstiges Ereignis/Zustand – Geburt/Entbindung"],
            ["Ärger", "Ärger"],
            ["Sonstige", "Hausnotruf aktiver Alarm"],
        ],
        "RD 2" => [
            ["Bewusstsein", "vitale Bedrohung"],
            ["Bewusstsein", "Nachforderung NA"],
            ["Atmung", "vitale Bedrohung"],
            ["Atmung", "Nachforderung NA"],
            ["Herz/Kreislauf", "vitale Bedrohung"],
            ["Herz/Kreislauf", "Kreislaufstillstand/Reanimation"],
            ["Herz/Kreislauf", "Nachforderung NA"],
            ["", "Schmerzen – stark"],
            ["", "Schmerzen – Nachforderung NA"],
            ["Neuro/Psych", "Neuro – vitale Bedrohung"],
            ["Neuro/Psych", "Neuro – Nachforderung NA"],
            ["Neuro/Psych", "Psych – vitale Bedrohung"],
            ["Neuro/Psych", "Psych – vitale Bedrohung – mit Polizei"],
            ["Neuro/Psych", "Psych – Nachforderung NA"],
            ["Trauma", "vitale Bedrohung – Person verletzt schwer"],
            ["Trauma", "vitale Bedrohung – Verkehrsunfall (VU) nur RD"],
            ["Trauma", "vitale Bedrohung – Arbeitsunfall"],
            ["Trauma", "vitale Bedrohung – Starke Blutung"],
            [
                "Trauma",
                "vitale Bedrohung – Unfall (Schule, Kindergarten, Kita)",
            ],
            ["Trauma", "Nachforderung NA"],
            ["Verlegung", "Verlegung – Notfalltransport mit NA"],
            ["Sonstige", "Sonstiges Ereignis/Zustand – vitale Bedrohung"],
            [
                "Sonstige",
                "Sonstiges Ereignis/Zustand – vitale Bedrohung – Intoxikation",
            ],
            ["Sonstige", "Sonstiges Ereignis/Zustand – Geburt/Entbindung akut"],
            [
                "Sonstige",
                "Sonstiges Ereignis/Zustand – vitale Bedrohung – Nachforderung NA",
            ],
            ["Ärger", "Ärger – vitale Bedrohung"],
            ["Ärger", "Ärger – Geiselnahme"],
            ["Ärger", "Ärger – Schuss, Hieb- und Stichverletzung(en)"],
            ["Ärger", "Ärger – vitale Bedrohung – Nachforderung NA"],
        ],
        "RD 2-KIND" => [
            ["Kind", "(bis 12 Jahre) Erkrankt – vitale Bedrohung"],
            ["Kind", "(bis 12 Jahre) Trauma – vitale Bedrohung"],
            ["Kind", "(bis 12 Jahre) Kreislaufstillstand/Reanimation"],
            ["Kind", "(bis 1 Jahr) Kreislaufstillstand/Reanimation"],
            ["Kind", "(bis 12 Jahre) Nachforderung NA"],
        ],
        "RD BERGRETTUNG" => [
            ["Bergrettung", "Erkundung/Vermisstensuche"],
            ["Bergrettung", "Rettungsdiensteinsatz in unwegsamen Gelände"],
            ["Bergrettung", "Höhlenunfall"],
            ["Bergrettung", "Bergrettung – Lawinenunfall"],
            ["Bergrettung", "Bergrettung – Canyonunfall"],
            ["Bergrettung", "Bergrettung – Skiunfall"],
            ["Bergrettung", "Seilbahnevakuierung"],
            ["Bergrettung", "Gleitschirm/Drachen in Baum"],
            ["Bergrettung", "fachliche Unterstützung für Andere"],
        ],
        "RD WASSERNOT 0" => [["Wasserrettung", "Hilfeleistung"]],
        "RD WASSERNOT 1" => [["Wasserrettung", "gekentertes Boot"]],
        "RD WASSERNOT 2" => [
            ["Wasserrettung", "mehrere gekenterte Boote"],
            ["Wasserrettung", "Vermisstensuche"],
        ],
        "RD WASSERNOT 3" => [["Wasserrettung", "1 Person in Wassernot"]],
        "RD WASSERNOT 4" => [
            ["Wasserrettung", "2 bis 3 Personen in Wassernot"],
        ],
        "RD WASSERNOT 5" => [["Wasserrettung", "ab 4 Personen in Wassernot"]],
        "RD TAUCHUNFALL" => [["Wasserrettung", "Wasserrettung – Tauchunfall"]],
        "RD EISUNFALL 1" => [
            ["Wasserrettung", "auf dem Eis verletzt/erkrankt"],
        ],
        "RD EISUNFALL 2" => [
            ["Wasserrettung", "1 bis 2 Person(en) im Eis eingebrochen"],
        ],
        "RD EISUNFALL 3" => [
            ["Wasserrettung", "ab 3 Personen im Eis eingebrochen"],
        ],
        "RD KTP" => [
            ["KTP", "KTP – Transport zum Krankenhaus"],
            ["KTP", "KTP – Verlegung"],
            ["KTP", "KTP – Heimfahrt"],
            ["KTP", "KTP – Ambulanzfahrt"],
            ["KTP", "KTP – Unterbringung"],
            ["KTP", "KTP – Inkubator"],
            ["KTP", "KTP – Dialyse"],
            ["KTP", "KTP – nicht disponibel (Prio 2)"],
            ["KTP", "KTP – Wohnungswechsel"],
            ["KTP", "KTP – sonstiger Transport"],
            ["Verlegung", "Verlegung – nicht disponibel mit KTW (Prio 1)"],
        ],
        "RD KTP/RTW" => [
            ["KTP", "KTP – Übernahme Landeplatz"],
            ["KTP", "KTP – mit RTW"],
            ["KTP", "KTP – Schwergewichtiger Patient"],
        ],
        "RD INFEKT GR4 / E" => [["KTP", "Infekt Gr. 4/E"]],
        "RD VEF" => [
            ["Verlegung", "Verlegung – VEF"],
            ["Verlegung", "Verlegung – VEF und RTW"],
        ],
        "RD ITW" => [["Verlegung", "Verlegung – ITW"]],
        "RD ITH" => [["Verlegung", "Verlegung – ITH"]],
        "RD AMOK RD" => [["Ärger", "Ärger – Amok"]],
        "RD 3" => [["Sonstige", "2 oder 3 verletzte/erkrankte Personen"]],
        "RD 4" => [["Sonstige", "4 oder 5 verletzte/erkrankte Personen"]],
        "RD 5" => [["Sonstige", "6 bis 9 verletzte/erkrankte Personen"]],
        "RD MANV 10 – 15" => [
            ["Sonstige", "10 bis 15 verletzte/erkrankte Personen"],
        ],
        "RD MANV 16 – 25" => [
            ["Sonstige", "16 bis 25 verletzte/erkrankte Personen"],
        ],
        "RD MANV 26 – 50" => [
            ["Sonstige", "26 bis 50 verletzte/erkrankte Personen"],
        ],
        "RD MANV 51 – 100" => [
            ["Sonstige", "51 bis 100 verletzte/erkrankte Personen"],
        ],
        "RD MANV ab 100" => [
            ["Sonstige", "mehr als 100 verletzte/erkrankte Personen"],
        ],
        "RD ABSICHERUNG" => [
            ["Sonstige", "Bereitstellung Rettungsmittel"],
            ["Sonstige", "Dienstfahrt"],
        ],
        "RD SONSTIGE" => [
            ["Sonstige", "Werkstattfahrt"],
            ["Sonstige", "Gebietsabsicherung"],
        ],
        "RD BETREUUNG" => [
            ["Sonstige", "Betreuung von Personen Anzahl kleiner 50"],
            ["Sonstige", "Betreuung von Personen Anzahl größer 50"],
        ],
        "RD HILFE / SONSTIGE" => [
            ["Sonstige", "Hilfeleistung – nicht zeitkritisch"],
            ["Sonstige", "Lotsenfahrt durch RD-Fahrzeuge"],
            [
                "Sonstige",
                "Transport – von Transplantat / Organ / Blutkonserven / med. Gerät",
            ],
        ],
        "RD ÜBERÖRTLICH" => [
            ["Sonstige", "Anforderung RD von Fremd-ILS Bayern"],
            ["Sonstige", "Anforderung RD von Fremd-ILS nicht Bayern"],
        ],
        "SON BELEUCHTUNG" => [["Sonstige", ""]],
        "SON EINGLEISEN" => [["Sonstige", ""]],
        "SON HILFE / SONSTIGES FW" => [["Sonstige", ""]],
        "SON HUBSCHRAUBERLANDUNG" => [["Sonstige", ""]],
        "SON MOTORRADSTREIFE" => [["Sonstige", "Motorradstreife"]],
        "SON PSNV (B)" => [["PSNV", "Betroffene"]],
        "SON PSNV (E)" => [["PSNV", "Einsatzkräfte"]],
        "SON THW BEREITSCHAFT" => [["", ""]],
        "SON TRAGEHILFE" => [["Sonstige", "Tragehilfe für den Rettungsdienst"]],
        "SON ÜBERÖRTLICHER EINSATZ" => [["Sonstige", ""]],
        "INF ABNAHME BMA" => [["BMA", "Abnahme BMA"]],
        "INF APOTHEKENAUSKUNFT" => [["Auskunft", "Apothekenauskunft"]],
        "INF AUSFALL" => [
            ["Ausfall", "Ausfall – Fahrzeugdefekt"],
            ["Ausfall", "Ausfall – Gerätedefekt"],
            ["Ausfall", "Ausfall – Eigenunfall"],
            ["Ausfall", "Ausfall – Planungsfehler"],
            ["Ausfall", "Ausfall – Personalausfall RD-Personal"],
            ["Ausfall", "Ausfall – Personalverschulden"],
            ["Ausfall", "Ausfall – Personalausfall Arzt"],
            ["Ausfall", "Ausfall – Witterung"],
            ["Ausfall", "Ausfall – Desinfektion"],
        ],
        "INF BMA PROBE" => [["BMA", "BMA Probe"]],
        "INF BMA STÖRUNG" => [["BMA", "BMA Störung"]],
        "INF EIGENUNFALL" => [["Benachrichtigung", "Eigenunfall"]],
        "INF GIFTNOTRUF" => [["INF", "Giftnotruf"]],
        "INF HOCHWASSERMELDUNG" => [["Benachrichtigung", "Hochwassermeldung"]],
        "INF KASSENÄRZTLICHER BEREITSCHAFTSDIENST" => [
            ["Auskunft", "Vermittlung KVB-Arzt"],
        ],
        "INF LUFTBEOBACHTUNG" => [["Sonstiges", "Luftbeobachtung"]],
        "INF ÖFFENTLICHKEITSARBEIT" => [["Sonstiges", "Öffentlichkeitsarbeit"]],
        "INF PROBEALARM" => [["Sonstiges", "Probealarm"]],
        "INF SAN-DIENST" => [["Sonstiges", "Sanitätsdienst"]],
        "INF SICHERHEITSWACHE" => [["Sonstiges", "Sicherheitswache"]],
        "INF UNWETTERWARNUNG" => [["Benachrichtigung", "Unwetterwarnung"]],
        "INF VERKEHRSSICHERUNG" => [["Sonstiges", "Verkehrssicherung"]],
        "INF WACHBESETZUNG" => [["Sonstiges", "Wachbesetzung"]],
        "INF ZAHNARZTNOTDIENST" => [["Auskunft", "Zahnarztnotdienst"]],
        // Eigenes Stichwort, nicht von der Leitstelle alarmiert.
        "Freiwillige Tätigkeit" => [["", ""]],
    ];
}

/** Begriffsname aus Stichwort, Kategorie und Schlagwort. */
function elfzwo_einsatzstichwort_name($stichwort, $kategorie, $schlagwort)
{
    return implode(
        " ",
        array_filter([$stichwort, $kategorie, $schlagwort], "strlen"),
    );
}

/** Alle gültigen Begriffsnamen => Name des Eltern-Begriffs ('' für die Stichwort-Gruppen). */
function elfzwo_einsatzstichwort_names()
{
    static $names = null;
    if (null !== $names) {
        return $names;
    }
    $names = [];
    foreach (elfzwo_einsatzstichwoerter() as $stichwort => $eintraege) {
        $names[$stichwort] = "";
    }
    foreach (elfzwo_einsatzstichwoerter() as $stichwort => $eintraege) {
        foreach ($eintraege as $eintrag) {
            $name = elfzwo_einsatzstichwort_name(
                $stichwort,
                $eintrag[0],
                $eintrag[1],
            );
            if (!isset($names[$name])) {
                $names[$name] = $stichwort;
            }
        }
    }
    return $names;
}

/** Nur Begriffe aus der festen Liste dürfen einem Einsatz zugewiesen werden. */
function elfzwo_einsatzstichwort_is_valid_term($term_id)
{
    $term = get_term((int) $term_id, "einsatzstichwort");
    return $term &&
        !is_wp_error($term) &&
        isset(
            elfzwo_einsatzstichwort_names()[
                wp_specialchars_decode($term->name, ENT_QUOTES)
            ],
        );
}

/** Vergleichsform alter Begriffsnamen: nur Buchstaben/Ziffern, ohne "Regionalschlagwort". */
function elfzwo_einsatzstichwort_normalize($name)
{
    $name = mb_strtolower(wp_specialchars_decode($name, ENT_QUOTES));
    $name = str_replace("regionalschlagwort", "", $name);
    return preg_replace("/[^\p{L}\p{N}]+/u", "", $name);
}

/**
 * Bringt die Begriffe in der Datenbank auf den Stand der festen Liste.
 * Läuft nur, wenn sich die Liste seit dem letzten Abgleich geändert hat.
 *
 * - Fehlende Begriffe werden angelegt, falsche Eltern korrigiert.
 * - Nicht mehr gelistete, unbenutzte Begriffe werden gelöscht.
 * - Nicht mehr gelistete, aber zugewiesene Begriffe werden auf den
 *   passenden neuen Begriff umgestellt (gleiche Vergleichsform oder eine
 *   ist Anfang der anderen, z. B. "SON HILFE / SONSTIGES FW Sonstige Hilfe
 *   / Sonstiges FW" → "SON HILFE / SONSTIGES FW Sonstige"); der Titel der
 *   betroffenen Einsätze wird nachgezogen. Ohne passenden Begriff bleibt
 *   die Zuordnung unangetastet, damit keine Einsatzdaten verloren gehen.
 */
function elfzwo_sync_einsatzstichwoerter()
{
    $wanted = elfzwo_einsatzstichwort_names();
    $version = md5(wp_json_encode($wanted));
    if (get_option("elfzwo_einsatzstichwoerter_version") === $version) {
        return;
    }

    $existing = get_terms([
        "taxonomy" => "einsatzstichwort",
        "hide_empty" => false,
    ]);
    if (is_wp_error($existing)) {
        return;
    }

    wp_defer_term_counting(true);

    $ids = []; // Begriffsname => term_id
    $obsolete = [];
    foreach ($existing as $term) {
        $name = wp_specialchars_decode($term->name, ENT_QUOTES);
        if (isset($wanted[$name]) && !isset($ids[$name])) {
            $ids[$name] = (int) $term->term_id;
        } else {
            $obsolete[] = $term;
        }
    }

    $touched_posts = [];
    $unmapped = [];
    foreach ($obsolete as $term) {
        if (!$term->count) {
            wp_delete_term($term->term_id, "einsatzstichwort");
            continue;
        }

        $old = elfzwo_einsatzstichwort_normalize($term->name);
        $target = "";
        $best = 0;
        foreach ($wanted as $name => $parent) {
            $new = elfzwo_einsatzstichwort_normalize($name);
            if ($new === $old) {
                $target = $name;
                break;
            }
            if (
                "" !== $parent &&
                strlen($new) > $best &&
                (0 === strpos($old, $new) || 0 === strpos($new, $old))
            ) {
                $target = $name;
                $best = strlen($new);
            }
        }
        if ("" === $target) {
            $unmapped[] = (int) $term->term_id;
            continue;
        }

        $posts = get_objects_in_term($term->term_id, "einsatzstichwort");
        $posts = is_wp_error($posts) ? [] : $posts;
        $touched_posts = array_merge($touched_posts, $posts);
        if (isset($ids[$target])) {
            foreach ($posts as $post_id) {
                wp_set_object_terms(
                    (int) $post_id,
                    [$ids[$target]],
                    "einsatzstichwort",
                    false,
                );
            }
            wp_delete_term($term->term_id, "einsatzstichwort");
        } else {
            wp_update_term($term->term_id, "einsatzstichwort", [
                "name" => $target,
                "slug" => "",
            ]);
            $ids[$target] = (int) $term->term_id;
        }
    }

    // Gruppen zuerst, damit die Kinder ihren Eltern-Begriff finden.
    foreach ([true, false] as $groups) {
        foreach ($wanted as $name => $parent) {
            if (("" === $parent) !== $groups) {
                continue;
            }
            $parent_id = "" === $parent ? 0 : $ids[$parent] ?? 0;
            if (isset($ids[$name])) {
                $term = get_term($ids[$name], "einsatzstichwort");
                if (
                    $term &&
                    !is_wp_error($term) &&
                    (int) $term->parent !== $parent_id
                ) {
                    wp_update_term($ids[$name], "einsatzstichwort", [
                        "parent" => $parent_id,
                    ]);
                }
                continue;
            }
            $result = wp_insert_term($name, "einsatzstichwort", [
                "parent" => $parent_id,
            ]);
            if (!is_wp_error($result)) {
                $ids[$name] = (int) $result["term_id"];
            }
        }
    }

    wp_defer_term_counting(false);
    clean_taxonomy_cache("einsatzstichwort");

    foreach (array_unique(array_map("intval", $touched_posts)) as $post_id) {
        elfzwo_autogenerate_einsatz_title($post_id);
    }

    update_option("elfzwo_einsatzstichwoerter_unmapped", $unmapped, false);
    update_option("elfzwo_einsatzstichwoerter_version", $version);
}
add_action("init", "elfzwo_sync_einsatzstichwoerter", 20);

/**
 * Hinweis im Backend, falls Einsätze noch alte Begriffe tragen, für die es
 * in der festen Liste keine Entsprechung gibt -- diese müssen am jeweiligen
 * Einsatz neu gewählt werden.
 */
function elfzwo_einsatzstichwoerter_unmapped_notice()
{
    $unmapped = array_filter(
        (array) get_option("elfzwo_einsatzstichwoerter_unmapped", []),
    );
    if (!$unmapped || !current_user_can("edit_posts")) {
        return;
    }
    $names = [];
    foreach ($unmapped as $term_id) {
        $term = get_term($term_id, "einsatzstichwort");
        if ($term && !is_wp_error($term) && $term->count) {
            $names[] = $term->name;
        }
    }
    if (!$names) {
        return;
    }
    printf(
        '<div class="notice notice-warning"><p><strong>Veraltete Einsatzstichwörter:</strong> Folgende Begriffe sind nicht mehr in der Alarmierungsbekanntmachung enthalten und noch Einsätzen zugewiesen – bitte dort ein aktuelles Stichwort wählen: %s</p></div>',
        esc_html(implode(", ", $names)),
    );
}
add_action("admin_notices", "elfzwo_einsatzstichwoerter_unmapped_notice");
