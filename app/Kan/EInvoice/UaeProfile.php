<?php
namespace App\Kan\EInvoice;

use InvalidArgumentException;

/** UAE jurisdiction rules for the KAN integration profile, not a PINT validator. */
final class UaeProfile
{
    const SCHEME = '0235';
    const VERSION = 2;
    const EMIRATES = ['Abu Dhabi','Dubai','Sharjah','Ajman','Umm Al Quwain','Ras Al Khaimah','Fujairah'];
    const REGISTRATION_TYPES = ['TL'=>'Trade / commercial licence','EID'=>'Emirates ID','PAS'=>'Passport','CD'=>'Cabinet decision'];
    const PAYMENT_MEANS = ['30'=>'Credit transfer','48'=>'Bank card','10'=>'Cash','20'=>'Cheque','1'=>'Unspecified'];

    private static function need($condition, $message)
    {
        if (!$condition) throw new InvalidArgumentException($message);
    }

    public static function phase($entity, $revenue)
    {
        if ($entity === 'government') return ['appoint'=>'2027-03-31','implement'=>'2027-10-01'];
        if ($entity === 'business' && $revenue === 'ge_50m') return ['appoint'=>'2026-10-30','implement'=>'2027-01-01'];
        if ($entity === 'business' && $revenue === 'lt_50m') return ['appoint'=>'2027-03-31','implement'=>'2027-07-01'];
        return null;
    }

    public static function legal(array $p)
    {
        $type = $p['legal_registration_type'] ?? '';
        self::need(isset(self::REGISTRATION_TYPES[$type]), 'Select a UAE legal registration type.');
        self::need(trim((string)($p['legal_registration_id'] ?? '')) !== '', 'Enter the UAE legal registration identifier.');
        if ($type === 'TL') self::need(trim((string)($p['registration_authority'] ?? '')) !== '', 'Enter the trade licence issuing authority.');
        if ($type === 'PAS') self::need(preg_match('/^[A-Z]{2}$/D', (string)($p['passport_country'] ?? '')) === 1, 'Enter the passport issuing ISO country code.');
    }

    public static function normalize(array $p)
    {
        $vat = $p['vat_status'] ?? '';
        $tin = trim((string)($p['tin'] ?? ''));
        $trn = trim((string)($p['tax_id'] ?? ''));
        self::need(in_array($vat,['registered','not_registered'],true), 'Select VAT registration status.');
        self::need(preg_match('/^\d{10}$/D',$tin) === 1, 'Enter the FTA-issued 10-digit TIN.');
        if ($vat === 'registered') {
            self::need(preg_match('/^\d{15}$/D',$trn) === 1, 'Enter the 15-digit VAT TRN.');
            self::need(substr($trn,0,10) === $tin, 'TIN must match the first ten digits of the VAT TRN for this taxpayer. Resolve discrepancies with FTA before continuing.');
        } else {
            self::need($trn === '', 'Do not enter a VAT TRN for a non-VAT registered entity.');
        }
        self::need(in_array($p['emirate'] ?? '',self::EMIRATES,true), 'Select one of the seven UAE emirates.');
        self::legal($p);
        self::need(in_array($p['entity_type'] ?? '',['business','government'],true), 'Select entity type.');
        self::need(in_array($p['revenue_band'] ?? '',['ge_50m','lt_50m','na','review'],true), 'Select annual revenue band.');
        self::need(($p['entity_type'] === 'government') === ($p['revenue_band'] === 'na'), 'Only government entities use the not-applicable revenue band.');
        self::need(in_array($p['scope_status'] ?? '',['in_scope','b2c_only','review'],true), 'Select the assessed transaction scope.');
        self::need(in_array($p['onboarding_status'] ?? '',['not_started','in_progress','onboarded'],true), 'Select the EmaraTax / ASP onboarding status.');
        $p['tax_id'] = $vat === 'registered' ? $trn : $tin; // internal stable identity, not necessarily a VAT TRN
        $p['endpoint_id'] = $tin;
        $p['endpoint_scheme'] = self::SCHEME;
        $p['uae_profile_version'] = self::VERSION;
        $p['registration_authority'] = $p['legal_registration_type'] === 'TL' ? ($p['registration_authority'] ?? null) : null;
        $p['passport_country'] = $p['legal_registration_type'] === 'PAS' ? ($p['passport_country'] ?? null) : null;
        return $p;
    }

    /** The existing sales mapper handles only domestic VAT-registered ordinary B2B invoices. */
    public static function assertSupported(array $p, $mode)
    {
        self::need(($p['uae_profile_version'] ?? null) === self::VERSION, 'Review and save the new UAE configuration before preparing new invoices.');
        self::need(($p['vat_status'] ?? '') === 'registered' && ($p['entity_type'] ?? '') === 'business',
            'This release supports VAT-registered business suppliers only. Use your ASP for other UAE invoice types.');
        self::need(($p['scope_status'] ?? '') === 'in_scope', 'Confirm the applicable UAE e-Invoicing scope in the issuing profile.');
        if ($mode !== 'local') {
            self::need(($p['onboarding_status'] ?? '') === 'onboarded', 'Complete EmaraTax and ASP onboarding before external invoice submission.');
            self::need(($p['mandatory_confirmed'] ?? false) === true, 'Finance must confirm scope, identity and ASP onboarding.');
            self::need(self::phase($p['entity_type'], $p['revenue_band']) !== null, 'Confirm the UAE revenue phase before external submission.');
        }
    }
}
