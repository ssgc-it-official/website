<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DocumentSectionsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('document_sections')->delete();
        
        \DB::table('document_sections')->insert(array (
            0 => 
            array (
                'id' => 2,
                'name' => 'HSE Integrated Management System',
                'title' => 'HSE Integrated Management System Handbook',
                'heading' => 'HSE Integrated Management System Handbook',
                'sub_heading' => 'Download HSE Integrated Management System Handbook',
                'slug' => 'hse-handbook',
                'created_at' => '2026-11-25 09:12:38',
                'updated_at' => '2026-11-26 09:52:33',
            ),
            1 => 
            array (
                'id' => 3,
                'name' => 'environmental impact assessment',
                'title' => 'Environmental Impact Assessment RLNG-II',
                'heading' => 'Environmental Impact Assessment Report',
                'sub_heading' => 'Download Environmental Impact Assessment Report for the RLNG-II Pipeline Project',
                'slug' => 'environmental-impact-assessment',
                'created_at' => '2026-11-25 10:00:00',
                'updated_at' => '2026-11-25 15:28:10',
            ),
            2 => 
            array (
                'id' => 4,
                'name' => 'State-Owned Enterprises',
            'title' => 'The State-Owned Enterprises (C-Level Appointments) Guidelines 2024',
            'heading' => 'The State-Owned Enterprises (C-Level Appointments) Guidelines 2024',
            'sub_heading' => 'Download The State-Owned Enterprises (C-Level Appointments) Guidelines 2024 ',
                'slug' => 'state-owned-enterprises',
                'created_at' => '2026-11-25 15:43:10',
                'updated_at' => '2026-11-25 15:43:10',
            ),
            3 => 
            array (
                'id' => 5,
                'name' => 'Pakistan Gas Network Code',
                'title' => 'Pakistan Gas Network Code',
                'heading' => 'Pakistan Gas Network Code',
                'sub_heading' => 'Pakistan Gas Network Code - Download PDF',
                'slug' => 'pakistan-gas-network-code',
                'created_at' => '2026-11-25 15:48:56',
                'updated_at' => '2026-11-25 15:48:56',
            ),
            4 => 
            array (
                'id' => 6,
                'name' => 'Pakistan Gas Network Code – Amendment',
                'title' => 'Pakistan Gas Network Code – Amendment',
                'heading' => 'Pakistan Gas Network Code – Amendment',
                'sub_heading' => 'Pakistan Gas Network Code - Amendment - Download PDF',
                'slug' => 'pakistan-gas-network-code-amendment',
                'created_at' => '2026-11-25 15:50:29',
                'updated_at' => '2026-11-25 15:50:29',
            ),
            5 => 
            array (
                'id' => 7,
                'name' => 'License for Transmission',
                'title' => 'License for Transmission, Distribution, and Sale of Natural Gas',
                'heading' => 'License for Transmission, Distribution, and Sale of Natural Gas',
                'sub_heading' => 'Download License for Transmission, Distribution, and Sale of Natural Gas',
                'slug' => 'license-for-transmission',
                'created_at' => '2026-11-25 15:51:25',
                'updated_at' => '2026-11-25 15:51:25',
            ),
            6 => 
            array (
                'id' => 8,
                'name' => 'Capacity Information – Gas Transmission',
                'title' => 'Capacity Information – Gas Transmission',
                'heading' => 'Capacity Information ',
                'sub_heading' => 'Download - Capacity Information',
                'slug' => 'capacity-info-transmission',
                'created_at' => '2026-11-25 15:52:22',
                'updated_at' => '2026-11-26 09:56:16',
            ),
            7 => 
            array (
                'id' => 9,
                'name' => 'List of Focal Persons',
                'title' => 'List of Focal Persons',
                'heading' => 'List of Focal Persons',
                'sub_heading' => 'Download SSGC List of Focal Persons',
                'slug' => 'list-of-focal-persons',
                'created_at' => '2026-11-25 16:02:48',
                'updated_at' => '2026-11-25 16:02:48',
            ),
            8 => 
            array (
                'id' => 10,
                'name' => 'Ten Years At a Glance',
                'title' => 'Ten Years At a Glance',
                'heading' => 'Ten Years At a Glance',
                'sub_heading' => 'Download Ten Years At A Glance PDF document',
                'slug' => 'ten-years-at-a-glance',
                'created_at' => '2026-11-25 16:05:36',
                'updated_at' => '2026-11-25 16:05:36',
            ),
            9 => 
            array (
                'id' => 11,
                'name' => 'Annual Progress on Business',
                'title' => 'Annual Progress on Business Plan FY 2025-2028',
                'heading' => 'Annual Progress on Business Plan FY 2025-2028',
                'sub_heading' => 'Download the Annual Progress on Business Plan FY 2025-2028',
                'slug' => 'annual-progress-on-business-plan',
                'created_at' => '2026-11-25 16:07:10',
                'updated_at' => '2026-11-26 10:00:05',
            ),
            10 => 
            array (
                'id' => 12,
                'name' => 'Domestic Connection Form',
                'title' => 'Domestic Connection Form',
                'heading' => 'Domestic Connection Form',
                'sub_heading' => 'Download Domestic Connection Form',
                'slug' => 'domestic-connection-form',
                'created_at' => '2026-11-25 16:09:57',
                'updated_at' => '2026-11-25 16:09:57',
            ),
            11 => 
            array (
                'id' => 13,
                'name' => 'Commercial Connection Form',
                'title' => 'Commercial Connection Form',
                'heading' => 'Commercial Connection Form',
                'sub_heading' => 'Download Commercial Connection Application Form',
                'slug' => 'commercial-connection-form',
                'created_at' => '2026-11-25 16:10:59',
                'updated_at' => '2026-11-25 16:10:59',
            ),
            12 => 
            array (
                'id' => 14,
                'name' => 'Commercial Connection Contract',
                'title' => 'Commercial Connection Contract',
                'heading' => 'Commercial Connection Contract',
                'sub_heading' => 'Download Commercial Connection Contract ',
                'slug' => 'commercial-connection-contract',
                'created_at' => '2026-11-25 16:12:05',
                'updated_at' => '2026-11-25 16:12:05',
            ),
            13 => 
            array (
                'id' => 15,
                'name' => 'Industrial Connection Form',
                'title' => 'Industrial Connection Form',
                'heading' => 'Industrial Connection Form',
                'sub_heading' => 'Download Industrial Connection Form',
                'slug' => 'industrial-connection-form',
                'created_at' => '2026-11-25 16:13:04',
                'updated_at' => '2026-11-25 16:13:04',
            ),
            14 => 
            array (
                'id' => 16,
                'name' => 'RLNG Contract – Industrial',
                'title' => 'RLNG Contract – Industrial',
                'heading' => 'RLNG Contract – Industrial',
                'sub_heading' => 'Download RLNG Contract – Industrial',
                'slug' => 'rlng-contract',
                'created_at' => '2026-11-25 16:14:33',
                'updated_at' => '2026-11-26 10:06:44',
            ),
            15 => 
            array (
                'id' => 17,
                'name' => 'Consumer Service Manual',
                'title' => 'Consumer Service Manual',
                'heading' => 'Consumer Service Manual',
                'sub_heading' => 'Download Consumer Service Manual',
                'slug' => 'consumer-service-manual',
                'created_at' => '2026-11-25 16:15:45',
                'updated_at' => '2026-11-25 16:15:45',
            ),
            16 => 
            array (
                'id' => 18,
                'name' => 'Scrutinizer Report for AGM',
                'title' => 'Scrutinizer Report for AGM 2022 held on 29 December 2023',
                'heading' => 'Scrutinizer Report for AGM 2022 held on 29 December 2023',
                'sub_heading' => 'Download Scrutinizer Report for AGM',
                'slug' => 'scrutinizer-report-for-agm-2022',
                'created_at' => '2026-11-25 16:16:49',
                'updated_at' => '2026-11-26 10:09:29',
            ),
            17 => 
            array (
                'id' => 19,
                'name' => 'Scrutinizer Report',
                'title' => 'Scrutinizer Report',
                'heading' => 'Scrutinizer Report',
                'sub_heading' => 'Download Scrutinizer Report',
                'slug' => 'scrutinizer-report-2025',
                'created_at' => '2026-11-25 16:17:58',
                'updated_at' => '2026-11-26 10:08:54',
            ),
            18 => 
            array (
                'id' => 20,
                'name' => 'Statement of Corporate Intent',
                'title' => 'Statement of Corporate Intent',
                'heading' => 'Statement of Corporate Intent',
                'sub_heading' => 'Download Statement of Corporate Intent',
                'slug' => 'statement-of-corporate-intent',
                'created_at' => '2026-11-25 16:18:48',
                'updated_at' => '2026-11-25 16:18:48',
            ),
            19 => 
            array (
                'id' => 21,
                'name' => 'Notice of the 71st Annual General Meeting',
                'title' => 'Notice of the 71st Annual General Meeting',
                'heading' => 'Notice of the 71st Annual General Meeting',
                'sub_heading' => 'Download Notice of the 71st Annual General Meeting',
                'slug' => 'notice-of-71st-agm',
                'created_at' => '2026-11-25 16:19:38',
                'updated_at' => '2026-11-26 10:10:34',
            ),
            20 => 
            array (
                'id' => 22,
            'name' => 'Form of Proxy (71st AGM)',
            'title' => 'Form of Proxy (71st AGM)',
            'heading' => 'Form of Proxy (71st AGM)',
            'sub_heading' => 'Download Form of Proxy (71st AGM)',
                'slug' => 'form-of-proxy-71st-agm',
                'created_at' => '2026-11-25 16:20:47',
                'updated_at' => '2026-11-25 16:20:47',
            ),
            21 => 
            array (
                'id' => 23,
                'name' => 'Minutes of the 71st Annual General Meeting',
                'title' => 'Draft Minutes of the 71st Annual General Meeting',
                'heading' => 'Draft Minutes of the 71st Annual General Meeting',
                'sub_heading' => 'Download Draft Minutes of the 71st Annual General Meeting',
                'slug' => 'minutes-of-the-71st-annual-general-meeting',
                'created_at' => '2026-11-25 16:22:35',
                'updated_at' => '2026-11-25 16:22:35',
            ),
            22 => 
            array (
                'id' => 24,
                'name' => 'Corporate Briefing Presentation',
                'title' => 'Corporate Briefing Presentation',
                'heading' => 'Corporate Briefing Presentation',
                'sub_heading' => 'Download Corporate Briefing Presentation',
                'slug' => 'corporate-briefing-presentation',
                'created_at' => '2026-11-25 16:24:20',
                'updated_at' => '2026-11-25 16:24:20',
            ),
            23 => 
            array (
                'id' => 25,
                'name' => 'Notice Corporate Briefing Session',
                'title' => 'Notice of the Corporate Briefing Session',
                'heading' => 'Notice of the Corporate Briefing Session',
                'sub_heading' => 'Download Notice of the Corporate Briefing Session',
                'slug' => 'notice-corporate-briefing-session',
                'created_at' => '2026-11-25 16:25:20',
                'updated_at' => '2026-11-25 16:26:05',
            ),
            24 => 
            array (
                'id' => 26,
            'name' => 'Corporate Briefing Session (CBS)',
            'title' => 'Corporate Briefing Session (CBS)',
            'heading' => 'Corporate Briefing Session (CBS)',
            'sub_heading' => 'Downlaod Corporate Briefing Session (CBS)',
                'slug' => 'corporate-briefing-session',
                'created_at' => '2026-11-25 16:26:24',
                'updated_at' => '2026-11-26 10:16:18',
            ),
            25 => 
            array (
                'id' => 27,
                'name' => 'Annual Audited Financial Statements',
                'title' => 'Consent for Electronic Transmission of Annual Audited Financial Statements',
                'heading' => 'Consent for Electronic Transmission of Annual Audited Financial Statements',
                'sub_heading' => ' Download PDF file: Consent for Electronic Transmission of Annual Audited Financial Statements ',
                'slug' => 'annual-audited-financial-statements',
                'created_at' => '2026-11-26 08:55:47',
                'updated_at' => '2026-11-26 08:55:47',
            ),
            26 => 
            array (
                'id' => 28,
                'name' => 'Dividend Mandate Form',
                'title' => 'Dividend Mandate Form',
                'heading' => 'Dividend Mandate Form',
                'sub_heading' => 'Download the Dividend Mandate Form',
                'slug' => 'dividend-mandate-form',
                'created_at' => '2026-11-26 08:56:48',
                'updated_at' => '2026-11-26 08:56:48',
            ),
            27 => 
            array (
                'id' => 29,
                'name' => 'Report for AGM 29 December 2023',
                'title' => 'Scrutinizer Report for AGM 2022 held on 29 December 2023',
                'heading' => 'Scrutinizer Report for AGM 2022 held on 29 December 2023',
                'sub_heading' => 'Download Scrutinizer Report for AGM',
                'slug' => 'report-for-agm-29-december-2023',
                'created_at' => '2026-11-26 09:01:59',
                'updated_at' => '2026-11-26 09:01:59',
            ),
            28 => 
            array (
                'id' => 30,
                'name' => 'Blacklisting Mechanism',
                'title' => 'Blacklisting Mechanism',
                'heading' => 'Blacklisting Mechanism',
                'sub_heading' => 'Download SSGC Blacklisting Mechanism',
                'slug' => 'blacklisting-mechanism',
                'created_at' => '2026-11-26 09:17:50',
                'updated_at' => '2026-11-26 09:17:50',
            ),
            29 => 
            array (
                'id' => 31,
                'name' => 'Annual Procurement Plan 2026-27',
                'title' => 'Annual Procurement Plan 2026-27',
                'heading' => 'Annual Procurement Plan 2026-27',
                'sub_heading' => 'Download Annual Procurement Plan 2026-27',
                'slug' => 'annual-procurement-plan',
                'created_at' => '2026-11-26 09:18:32',
                'updated_at' => '2026-11-26 10:21:36',
            ),
            30 => 
            array (
                'id' => 32,
                'name' => 'Industrial Connection Contract',
                'title' => 'Industrial Connection Contract',
                'heading' => 'Industrial Connection Contract',
                'sub_heading' => 'Download Industrial Connection Contract',
                'slug' => 'industrial-connection-contract',
                'created_at' => '2026-11-26 10:05:36',
                'updated_at' => '2026-11-26 10:05:36',
            ),
            31 => 
            array (
                'id' => 33,
            'name' => 'Draft Minutes of the Extraordinary General Meeting (EOGM), 2025',
            'title' => 'Draft Minutes of the Extraordinary General Meeting (EOGM), 2025',
            'heading' => 'Draft Minutes of the Extraordinary General Meeting (EOGM), 2025',
            'sub_heading' => 'Download Draft Minutes of the Extraordinary General Meeting (EOGM), 2025',
                'slug' => 'draft-minutes-71st-agm',
                'created_at' => '2026-11-26 10:14:31',
                'updated_at' => '2026-11-26 10:14:31',
            ),
            32 => 
            array (
                'id' => 34,
                'name' => 'Consent for Electronic Transmission of Annual Audited Financial Statements',
                'title' => 'Consent for Electronic Transmission of Annual Audited Financial Statements',
                'heading' => 'Consent for Electronic Transmission of Annual Audited Financial Statements',
                'sub_heading' => 'download Consent for Electronic Transmission of Annual Audited Financial Statements',
                'slug' => 'consent-for-electronic-transmission',
                'created_at' => '2026-11-26 10:19:05',
                'updated_at' => '2026-11-26 10:19:05',
            ),
        ));
        
        
    }
}