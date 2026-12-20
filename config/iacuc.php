<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Pain / Invasiveness Categories (IACUC Form - Section B)
    |--------------------------------------------------------------------------
    */
    'pain_categories' => [
        'A' => [
            'title' => 'Category A - Experiments on most invertebrates or on live isolates',
            'examples' => 'The use of tissue culture and tissues obtained at necropsy or from the slaughterhouse; the use of eggs, protozoa or other single-celled organisms; experiments involving containment, incision or other invasive procedures on non-cephalopod invertebrates.',
        ],
        'B' => [
            'title' => 'Category B - Experiments which cause little or no discomfort or stress',
            'examples' => 'The short-term and skillful restraint of animals for purposes of observation or physical examination; blood sampling; injection of material in amounts that will not cause adverse reactions by the following routes: intravenous, subcutaneous, intra-muscular, intraperitoneal, or oral, but not intrathoracic or intracardiac (Category C); acute non-survival studies in which the animals are completely anesthetized and do not regain consciousness; approved methods of euthanasia following rapid unconsciousness, such as anesthetic overdose, or decapitation preceded by sedation or light anesthesia; short periods of food and/or water deprivation equivalent to periods of abstinence in nature.',
        ],
        'C' => [
            'title' => 'Category C - Experiments which cause minor stress or pain of short duration',
            'examples' => 'Cannulation or catheterization of blood vessels or body cavities under anesthesia; minor surgical procedures under anesthesia, such as biopsies, laparoscopy; short periods of restraint beyond that for simple observation or examination, but consistent with minimal distress; short periods of food and/or water deprivation which exceed periods of abstinence in nature; behavioral experiments on conscious animals that involve short term, stressful restraint; exposure to nonlethal levels of drugs or chemicals. Such procedures should not cause significant changes in the animal\'s appearance, in physiological parameters such as respiratory or cardiac rate, or fecal or urinary output, or in social responses.',
        ],
        'D' => [
            'title' => 'Category D - Experiments which cause moderate to severe distress or discomfort',
            'examples' => 'Major surgical conducted under general with subsequent recovery; prolonged (several hours or more) periods of physical restraint; induction of behavioral stresses such as maternal deprivation, aggression, procedures which cause severe, persistent or irreversible disruption of sensorimotor organization; the use of Freund\'s Complete Adjuvant.',
        ],
        'E' => [
            'title' => 'Category E - Procedures which cause severe pain near, at, or above the pain tolerance threshold of un-anesthetized conscious animals',
            'examples' => 'This Category of Invasiveness is not necessarily confined to surgical procedures, but may include exposure to noxious stimuli or agents whose effects are unknown; exposure to drugs or chemicals at levels that (may) markedly impair physiological systems and which cause death, severe pain, or extreme distress; completely new biomedical experiments which have a high degree of invasiveness, behavioral studies about which the effects of the degree of distress are not known; use of muscle relaxants or paralytic drugs without anesthetics; burn or trauma infliction on un-anesthetized animals.',
        ],
    ],


    'procedures' => [
        1  => 'Blood/tissue/feces collection',
        2  => 'Behavioral studies',
        3  => 'Antibody production/collection',
        4  => 'Restraint devices used',
        5  => 'Food/Water Regulation',
        6  => 'Chronic disease studies',
        7  => 'Administration of experimental agents',
        8  => 'Immunosuppression (Chemical, irradiation, genetic)',
        9  => 'Tumor Growth',
        10 => 'Breeding',
        11 => 'Death as an Endpoint',
        12 => 'Use of Hazardous Agents',
        13 => 'Survival Surgery',
        14 => 'Terminal Surgery',
        15 => 'Other Non-surgical procedures',
    ],

    /*
    |--------------------------------------------------------------------------
    | Application Fee / Payment Options (EGP)
    |--------------------------------------------------------------------------
    */
    'payment_options' => [
        'bachelor_protocol' => [
            'label' => 'بروتوكول بحث لطلاب مرحلة البكالوريوس',
            'amount' => 100,
            'price_label' => '100 جنيه',
        ],
        'master_protocol' => [
            'label' => 'بروتوكول بحث لطلاب مرحلة الماجستير',
            'amount' => 200,
            'price_label' => '200 جنيه',
        ],
        'phd_protocol' => [
            'label' => 'بروتوكول بحث لطلاب مرحلة الدكتوراه',
            'amount' => 400,
            'price_label' => '400 جنيه',
        ],
        'unfunded_protocol' => [
            'label' => 'بروتوكول بحث غير ممول',
            'amount' => 500,
            'price_label' => '500 جنيه',
        ],
        'internal_funded_project' => [
            'label' => 'بروتوكول مشروع بحثى ممول من جهات داخليه',
            'amount' => 1000,
            'price_label' => '1000 جنيه',
        ],
        'approval_renewal' => [
            'label' => 'طلب تجديد الموافقة',
            'amount' => 500,
            'price_label' => '500 جنيه',
        ],
        're_evaluation_appeal' => [
            'label' => 'التظلم لاعادة تقييم البحث (للباحث المصري)',
            'amount' => 100,
            'price_label' => '100 جنيه',
        ],
        'training_courses' => [
            'label' => 'رسوم حضور دورات تأهيلية فى مجال رعاية حيوانات التجارب (للباحث المصري)',
            'amount' => 100,
            'price_label' => '100 جنيه / الساعة',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Required & Optional Attachments by Project Type (thesis / research)
    |--------------------------------------------------------------------------
    */
    'attachments' => [
        'research_attachment' => [
            'accept' => '.pdf,.doc,.docx',
            'mimes' => 'pdf,doc,docx',
            'file_hint' => 'PDF or Word file',
            'thesis' => [
                'visible' => true,
                'required' => true,
                'title' => 'Research Protocol',
                'description' => 'A copy of the research protocol in both English and Arabic, signed by the supervisors. The research title must not contain any abbreviations.',
                'label' => 'Research Protocol: A copy of the research protocol in both English and Arabic, signed by the supervisors. The research title must not contain any abbreviations.',
            ],
            'research' => [
                'visible' => true,
                'required' => true,
                'title' => 'Research Proposal',
                'description' => 'A copy of the research proposal (including the title page and the names of all participating researchers). The research title must not contain any abbreviations.',
                'label' => 'Research Proposal: A copy of the research proposal (including the title page and the names of all participating researchers). The research title must not contain any abbreviations.',
            ],
        ],
        'previous_agreement_attachment' => [
            'accept' => '.pdf,.doc,.docx,.jpg,.jpeg,.png',
            'mimes' => 'pdf,doc,docx,jpg,jpeg,png',
            'file_hint' => 'PDF, Word, or image file',
            'thesis' => [
                'visible' => true,
                'required' => true,
                'title' => 'Prior Ethics Approvals',
                'description' => 'Any prior approvals obtained from domestic or international Research Ethics Committees.',
                'label' => 'Prior Ethics Approvals: Any prior approvals obtained from domestic or international Research Ethics Committees.',
            ],
            'research' => [
                'visible' => true,
                'required' => false,
                'title' => 'Prior Ethics Approvals',
                'description' => 'Any prior approvals obtained from domestic or international Research Ethics Committees (in the case of a renewal).',
                'label' => 'Prior Ethics Approvals: Any prior approvals obtained from domestic or international Research Ethics Committees (in the case of a renewal).',
            ],
        ],
        'outside_asu_agreement_attachment' => [
            'accept' => '.pdf,.doc,.docx,.jpg,.jpeg,.png',
            'mimes' => 'pdf,doc,docx,jpg,jpeg,png',
            'file_hint' => 'PDF, Word, or image file',
            'thesis' => [
                'visible' => true,
                'required' => false,
                'title' => 'External Administrative Approval',
                'description' => 'If the thesis is to be conducted outside Ain Shams University, an administrative approval letter from the external institution where the research will take place.',
                'label' => 'External Administrative Approval: If the thesis is to be conducted outside Ain Shams University, an administrative approval letter from the external institution where the research will take place.',
            ],
            'research' => [
                'visible' => true,
                'required' => false,
                'title' => 'External Administrative Approval',
                'description' => 'If the research is to be conducted outside Ain Shams University, an administrative approval letter from the external institution where the study will take place.',
                'label' => 'External Administrative Approval: If the research is to be conducted outside Ain Shams University, an administrative approval letter from the external institution where the study will take place.',
            ],
        ],
        'agreement_attachment' => [
            'accept' => '.pdf,.doc,.docx,.jpg,.jpeg,.png',
            'mimes' => 'pdf,doc,docx,jpg,jpeg,png',
            'file_hint' => 'PDF, Word, or image file',
            'thesis' => [
                'visible' => true,
                'required' => true,
                'title' => 'Department Council Approval',
                'description' => 'Official approval letters from the Department\'s Postgraduate Studies Council confirming registration (addressed to either the Vice Dean of the Faculty or the Chair of the Research Ethics Committee). This applies to Master\'s and PhD students only.',
                'label' => 'Department Council Approval: Official approval letters from the Department\'s Postgraduate Studies Council confirming registration (addressed to either the Vice Dean of the Faculty or the Chair of the Research Ethics Committee). This applies to Master\'s and PhD students only.',
            ],
            'research' => [
                'visible' => false,
                'required' => false,
                'title' => '',
                'description' => '',
                'label' => '',
            ],
        ],
        'animal_house_agreement' => [
            'accept' => '.pdf,.doc,.docx,.jpg,.jpeg,.png',
            'mimes' => 'pdf,doc,docx,jpg,jpeg,png',
            'file_hint' => 'PDF, Word, or image file',
            'thesis' => [
                'visible' => true,
                'required' => true,
                'title' => 'Hosting Approval',
                'description' => 'Approval from the Animal Facility (Animal House) or the Head of the Academic Department agreeing to host the researcher, clearly stating the research title and the name of the Principal Investigator in both Arabic and English.',
                'label' => 'Hosting Approval: Approval from the Animal Facility (Animal House) or the Head of the Academic Department agreeing to host the researcher, clearly stating the research title and the name of the Principal Investigator in both Arabic and English.',
            ],
            'research' => [
                'visible' => true,
                'required' => true,
                'title' => 'Hosting Approval',
                'description' => 'Approval from the Animal Facility (Animal House) or the Head of the Academic Department agreeing to host the researcher, clearly stating the research title and the name of the Principal Investigator in both Arabic and English.',
                'label' => 'Hosting Approval: Approval from the Animal Facility (Animal House) or the Head of the Academic Department agreeing to host the researcher, clearly stating the research title and the name of the Principal Investigator in both Arabic and English.',
            ],
        ],
        'conflict_interest_attachment' => [
            'accept' => '.pdf,.doc,.docx,.jpg,.jpeg,.png',
            'mimes' => 'pdf,doc,docx,jpg,jpeg,png',
            'file_hint' => 'PDF, Word, or image file',
            'thesis' => [
                'visible' => true,
                'required' => true,
                'title' => 'Conflict of Interest Form',
                'description' => 'A Conflict of Interest form signed by all researchers (including the Master\'s or PhD candidate and all members of the supervisory committee), confirming their agreement to participate in the proposed study and their full awareness of all protocol details and procedures.',
                'label' => 'Conflict of Interest Form: A Conflict of Interest form signed by all researchers (including the Master\'s or PhD candidate and all members of the supervisory committee), confirming their agreement to participate in the proposed study and their full awareness of all protocol details and procedures.',
            ],
            'research' => [
                'visible' => true,
                'required' => true,
                'title' => 'Participation Consent Form',
                'description' => 'A Research Participation Consent Form signed by the Principal Investigator and all co-investigators, confirming their agreement to participate in the proposed study and their full awareness of all protocol details and procedures.',
                'label' => 'Participation Consent Form: A Research Participation Consent Form signed by the Principal Investigator and all co-investigators, confirming their agreement to participate in the proposed study and their full awareness of all protocol details and procedures.',
            ],
        ],
        'renewal_request_attachment' => [
            'accept' => '.pdf,.doc,.docx,.jpg,.jpeg,.png',
            'mimes' => 'pdf,doc,docx,jpg,jpeg,png',
            'file_hint' => 'PDF, Word, or image file',
            'thesis' => [
                'visible' => true,
                'required' => false,
                'title' => 'Renewal Request (if applicable)',
                'description' => 'In the case of a renewal application, a formal renewal request submitted by the Principal Investigator or the main thesis supervisor, stating the reasons for renewal, including any modifications to the protocol or changes in the list of researchers.',
                'label' => 'Renewal Request (if applicable): In the case of a renewal application, a formal renewal request submitted by the Principal Investigator or the main thesis supervisor, stating the reasons for renewal, including any modifications to the protocol or changes in the list of researchers.',
            ],
            'research' => [
                'visible' => true,
                'required' => false,
                'title' => 'Renewal Request (if applicable)',
                'description' => 'In the case of a renewal application, a formal renewal request submitted by the Principal Investigator, stating the reasons for renewal, including any modifications to the protocol or changes in the list of researchers.',
                'label' => 'Renewal Request (if applicable): In the case of a renewal application, a formal renewal request submitted by the Principal Investigator, stating the reasons for renewal, including any modifications to the protocol or changes in the list of researchers.',
            ],
        ],
    ],

];