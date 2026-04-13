# StudyNotes Seeders - Files to Update from 'explanation' to 'justifications'

## Files that need updating (16 files):

1. **D1L1T1_ProfessionalEthicsSeeder.php**
2. **D1L2T1_SecurityConceptsSeeder.php**
3. **D1L4T1_PrivacyDataProtectionSeeder.php**
4. **D1L5T1_RiskFoundationsSeeder.php**
5. **D1L5T2_ThreatModelingSeeder.php**
6. **D1L5T3_RiskAssessmentResponseSeeder.php**
7. **D1L5T4_RiskMonitoringReportingSeeder.php**
8. **D3L1T1_SecureDesignPrinciplesSeeder.php**
9. **D3L2T1_GovMilitaryModelsSeeder.php**
10. **D3L4T1_CryptographySolutionsSeeder.php**
11. **D3L5T1_CryptanalyticAttacksSeeder.php**
12. **D4L1T1_NetworkArchitectureSeeder.php**
13. **D4L2T1_NetworkInfrastructureSeeder.php**
14. **D4L3T1_NetworkTechnologiesSeeder.php**
15. **D4L4T1_ComponentSecuritySeeder.php**
16. **D4L5T1_SecureCommunicationsSeeder.php**

## Files already using 'justifications' (10 files - for reference):

1. D1L3T1_GovernanceAlignmentSeeder.php ✓
2. D1L3T2_OrganizationalStructureSeeder.php ✓
3. D1L3T3_PolicyDevelopmentSeeder.php ✓
4. D1L4T1_LegalRegulatoryInvestigationsSeeder.php ✓
5. D1L4T2_IPTradeControlsSeeder.php ✓
6. D1L6T1_SecurityPolicyDevelopmentSeeder.php ✓
7. D1L7T1_BusinessImpactAnalysisSeeder.php ✓
8. D1L8T1_SupplyChainRiskManagementSeeder.php ✓
9. D1L11T1_SecurityAwarenessSeeder.php ✓
10. D3L3T3_CloudSystemsSeeder.php ✓

## Required Changes:

### From (old format):
```php
'explanation' => 'Single explanation text for the entire question'
```

### To (new format):
```php
'justifications' => [
    'Justification for option 1',
    'Justification for option 2',
    'Justification for option 3',
    'Justification for option 4'
]
```

## Important Notes:

1. Each justification in the array corresponds to the option at the same index
2. For correct answers, the justification should explain why it's correct
3. For incorrect answers, the justification should explain why it's wrong
4. The number of justifications must match the number of options
5. For ordering questions (question_type_id = 4), provide justifications for each item explaining its position