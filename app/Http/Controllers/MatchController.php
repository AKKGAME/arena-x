<?php

namespace App\Http\Controllers;

use App\Models\League;
use App\Models\PubgMatch;
use App\Models\TeamRegistration;
use App\Models\RegistrationPlayer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MatchController extends Controller
{
    public function show(League $league, PubgMatch $match)
    {
        $errorMessage = '';
        
        try {
            $registered_slots = $match->teamRegistrations()
                                      ->with('players')
                                      ->get()
                                      ->keyBy('slot_id');
        } catch (\Exception $e) {
            $errorMessage = "Database Error: " . $e->getMessage();
            $registered_slots = collect();
        }
        
        return view('matches.show', [
            'match' => $match,
            'league' => $league,
            'registered_slots' => $registered_slots,
            'errorMessage' => $errorMessage,
        ]);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'match_id' => 'required|integer|exists:pubg_matches,id',
            'league_id' => 'required|integer|exists:leagues,id',
            'slot_id' => 'required|integer|min:1',
            'team_name' => 'required|string|max:255',
            'captain_contact' => 'required|string|max:255',
            'player_1_ign' => 'required|string|max:255',
            'player_2_ign' => 'required|string|max:255',
            'player_3_ign' => 'required|string|max:255',
            'player_4_ign' => 'required|string|max:255',
            'player_1_pubgid' => 'nullable|string|max:255',
            'player_2_pubgid' => 'nullable|string|max:255',
            'player_3_pubgid' => 'nullable|string|max:255',
            'player_4_pubgid' => 'nullable|string|max:255',
        ]);

        $match = PubgMatch::findOrFail($validated['match_id']);
        $user = Auth::user();

        try {
            $isSlotTaken = TeamRegistration::where('pubg_match_id', $match->id)
                                           ->where('slot_id', $validated['slot_id'])
                                           ->exists();
            if ($isSlotTaken) {
                return back()->with('error', 'This slot is already taken. Please choose another one.');
            }

            if ($user->wallet_balance < $match->registration_fee) {
                return back()->with('error', 'Insufficient funds. Please top up your wallet.');
            }

            DB::beginTransaction();
            
            $user->wallet_balance -= $match->registration_fee;
            $user->save();

            $team = TeamRegistration::create([
                'pubg_match_id' => $match->id,
                'user_id' => $user->id,
                'slot_id' => $validated['slot_id'],
                'team_name' => $validated['team_name'],
                'captain_contact' => $validated['captain_contact'],
                'status' => 'full', 
            ]);

            for ($i = 1; $i <= 4; $i++) {
                RegistrationPlayer::create([
                    'team_registration_id' => $team->id,
                    'ign' => $validated["player_{$i}_ign"],
                    'pubg_id' => $validated["player_{$i}_pubgid"],
                ]);
            }
            
            DB::commit();

            return redirect()->route('matches.show', ['league' => $match->league_id, 'match' => $match->id])
                             ->with('success', 'Team registration successful!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'An error occurred during registration. ' . $e->getMessage());
        }
    }
}