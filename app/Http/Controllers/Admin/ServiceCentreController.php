<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\ServiceCentre;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceCentreController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        $centres = ServiceCentre::with(['state', 'city'])
            ->when($search !== '', fn($query) => $query->where(function ($w) use ($search) {
                $w->where('title', 'like', "%{$search}%")
                    ->orWhere('pincode', 'like', "%{$search}%")
                    ->orWhereHas('city', fn($c) => $c->where('name', 'like', "%{$search}%"));
            }))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.service-centres.index', compact('centres', 'search'));
    }

    public function create()
    {
        return $this->form(new ServiceCentre(['status' => true]));
    }

    public function edit(ServiceCentre $serviceCentre)
    {
        return $this->form($serviceCentre);
    }

    public function store(Request $request)
    {
        ServiceCentre::create($this->validated($request));

        return redirect()->route('admin.service-centres.index')->with('success', 'Service centre added.');
    }

    public function update(Request $request, ServiceCentre $serviceCentre)
    {
        $serviceCentre->update($this->validated($request));

        return redirect()->route('admin.service-centres.index')->with('success', 'Service centre updated.');
    }

    public function destroy(ServiceCentre $serviceCentre)
    {
        $serviceCentre->delete();

        return response()->json(['success' => true, 'message' => 'Service centre deleted.']);
    }

    public function cities(State $state)
    {
        return response()->json(City::where('state_id', $state->id)->orderBy('name')->get(['id', 'name']));
    }

    private function form(ServiceCentre $centre)
    {
        // Agar states table me multiple countries hain to yahan country_id se filter karein
        $states = State::orderBy('name')->get(['id', 'name']);

        $stateId = old('state_id', $centre->state_id);
        $cities = $stateId ? City::where('state_id', $stateId)->orderBy('name')->get(['id', 'name']) : collect();

        return view('admin.service-centres.form', compact('centre', 'states', 'cities'));
    }

    private function validated(Request $request): array
    {
        // Admin poora <iframe> paste kare ya sirf URL, hum sirf src URL save karte hain
        $map = trim((string) $request->input('map_url'));
        if (preg_match('/src=["\']([^"\']+)["\']/i', $map, $m)) {
            $map = $m[1];
        }
        $request->merge(['map_url' => $map !== '' ? html_entity_decode($map) : null]);

        $data = $request->validate([
            'state_id' => ['required', 'exists:states,id'],
            'city_id' => ['required', Rule::exists('cities', 'id')->where('state_id', $request->input('state_id'))],
            'title' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:1000'],
            'pincode' => ['required', 'digits:6'],
            'map_url' => ['nullable', 'string', 'max:2000', 'starts_with:https://www.google.com/maps/embed'],
        ], [
            'map_url.starts_with' => 'Google Maps ka "Embed a map" wala iframe code paste karein.',
        ]);

        $data['status'] = $request->boolean('status');

        return $data;
    }
}
