<?php
defined('ABSPATH') || exit;
final class SANRO_AI_Response {
    static function resolve(string $query,array $sources,?callable $ranker=null): ?array {
        $c=SANRO_AI_Retrieval::candidates($query,$sources);
        if (count($c)===1) return $c[0];
        if (!$c) return null;
        // A uniquely title-relevant source is deterministic and needs no model.
        // Require at least half the query vocabulary in its title and a strict lead.
        $query_tokens=SANRO_AI_Retrieval::tokens($query); $scores=[];
        foreach ($c as $source) $scores[]=SANRO_AI_Retrieval::title_score($query,$source);
        $minimum=(int)ceil(count($query_tokens)/2);
        if (($scores[0]??0)>=$minimum&&($scores[0]??0)>($scores[1]??0)) return $c[0];
        if ($ranker===null) return null;
        // Only vocabulary already present in approved titles may leave the native process.
        $terms=[];
        foreach ($c as $s) $terms=array_merge($terms,SANRO_AI_Retrieval::tokens($s['title']));
        $safe=array_values(array_intersect(SANRO_AI_Retrieval::tokens($query),array_unique($terms)));
        $labels=array_map(static fn($s)=>$s['title'],$c);
        $output=$ranker($safe,$labels);
        return is_string($output)?SANRO_AI_Grounding::select($output,$c):null;
    }
    // Public inference intentionally not wired. This interface is for controlled QA
    // until model privacy, terms, scope classification and rate enforcement pass.
}
