<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEnquiryRequest;
use App\Mail\EnquiryReceived;
use App\Models\Enquiry;
use App\Support\Catalog;
use App\Support\Seo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ContactController extends Controller
{
    public function show(Request $request): View
    {
        $seo = Seo::make(
            'Contact us',
            'Contact Sanovex Biologicals in Indiranagar, Bengaluru for product information, distributor and stockist enquiries, quotes, institutional supply and careers.',
            'contact'
        )->breadcrumbs([['Contact us', 'contact']]);

        // Query values can be arrays (?type[]=x); accept only plain strings.
        $typeParam = is_string($request->query('type')) ? $request->query('type') : '';
        $brandParam = is_string($request->query('brand')) ? $request->query('brand') : '';

        $type = array_key_exists($typeParam, config('site.enquiry_types')) ? $typeParam : null;

        $brand = $brandParam !== '' ? Catalog::find($brandParam) : null;
        $quote = $type === 'quote';
        $presetMessage = $brand
            ? ($quote ? 'Please send me a quote for ' : 'I would like product information on ')."{$brand['name']} ({$brand['composition']}).".($quote ? "\nQuantity required: " : '')
            : null;

        return view('pages.contact', ['seo' => $seo, 'presetType' => $quote ? 'quote' : ($brand ? 'product' : $type), 'presetMessage' => $presetMessage]);
    }

    public function store(StoreEnquiryRequest $request): RedirectResponse
    {
        $enquiry = Enquiry::create($request->safe()->except('website') + [
            'ip' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 250, ''),
        ]);

        try {
            Mail::to(config('site.enquiry_recipient'))->send(new EnquiryReceived($enquiry));
        } catch (\Throwable $e) {
            // The enquiry is already stored; a mail outage must not lose it or break the form.
            Log::error('Enquiry notification failed', ['enquiry' => $enquiry->id, 'error' => $e->getMessage()]);
        }

        return redirect()->to(route('contact').'#enquiry-form')
            ->with('enquiry_sent', $enquiry->name);
    }
}
