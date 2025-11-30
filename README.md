# POC EAV (Entity Attribute Value) Pattern with dynamic encryption


# Jsonb
Autre methode à tester: Une table entité avec uniquement une valeur de type JSONB.

## Comparaison des approches EAV

### EAV avec table de valeurs Bytea vs Entité à table unique avec valeur jsonb
Pros & cons:   
Bytea:  
Pros:  
- Flexible (Ajout/suppression d'attributs)
- Facilement chiffrable
- Pas de duplication de données 
  
Cons:  
- Requêtes SQL on triviales avec jointures et difficiles à déchiffrer uniquement avec le sql
- Lecture potentiellement plus lente que le JSONB (à cause des jointures)

JSONB:  
Pros:  
- Requêtes SQL plus simples
- Lecture potentiellement plus rapides
- Gestion de données complexes plus facile (Objet et Tableaux)

Cons:  
- Chiffrement plus complexe
- Modification d'un attribut ou donnée nécessite la réecriture complète de l'objet
- Moins structuré
