<?php declare(strict_types=1);

namespace ItemsReview\View\Helper;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\DBAL\Connection;
use ItemsReview\Entity\Contracts;
use Laminas\View\Helper\AbstractHelper;
use Omeka\Entity\Item;
use Omeka\Entity\ItemSet;
use Omeka\Entity\Media;
use Omeka\Entity\Resource;
use Omeka\Entity\User;
use Interop\Container\ContainerInterface;
use ItemsReview\Common;
use PDO;

class getContracts extends AbstractHelper
{

    use Common;

    public function __construct($serviceLocator = Null, $requestedName = Null, $options = Null)
    {
        $this->setServiceLocator($serviceLocator);
    }

    public function __invoke($resource, $name = Null): array {

        // $common = $this->services->get('ItemReviwerCommon');
        $owner = Null;
        if(!empty($resource)){
            $owner = $resource->owner()->id();
        }
        $show = False;
        $showfor = False;
        $defaults = [];
        $filter = '';
        if($this->userIsReviewer($owner)){
            $show = $this->getSets('requirecfr');
            $defaults = $this->getSets('defscontractsforreviewers');
        }elseif($this->userIsContributor($owner)){
            $show = $this->getSets('requirecfc');
            $defaults = $this->getSets('defscontractsforcontributors');
        }

        if($this->getRoleCurentUser() !== $this->getRoleUser($owner)){
            $for = $this->getRoleCurentUser();
            if($this->isReviewer()){
                $show = $this->getSets('requirecfr');
                $defaultsfor = $this->getSets('defscontractsforreviewers');
            }elseif($this->isContributor()){
                $show = $this->getSets('requirecfc');
                $defaultsfor = $this->getSets('defscontractsforcontributors');
            }
        }

        $usedefs = $this->getSets('usedefscontracts');
        if(!empty($defaults)){
            $filter .= '`id` IN ('.join(', ', $defaults).')  OR ';
        }
        if(!empty($defaultsfor)){
            $filter .= '`id` IN ('.join(', ', $defaultsfor).')  OR ';
        }
        $filter .= '`audience` LIKE \'%'.$this->getRoleUser($owner).'%\'';
        if(!empty($for)){
            $filter .= ' OR `audience` LIKE \'%'.$for.'%\'';
        }

        $q = "SELECT * FROM `items_review_contracts` WHERE `active` = '1'";
        if(!empty($filter)){
            $q .= ' AND ('.$filter.')';
        }
        $q .= ";";
        $rc = $this->getConnection()->executeQuery($q);
            if(!empty($rc)){
                $result = $rc->fetchAll();
                if(!empty($result)){
                    // if(!empty($usedefs) && $usedefs == 'ifnotset'){
                        foreach($result as $ci => $cv){

                            if($cv['required'] == 2){
                                if($show == 1){
                                    $result[$ci]['required'] = 1;
                                }else{
                                    $result[$ci]['required'] = 0;
                                }
                            }

                            // if(in_array($cv['id'], $defaults)){
                                // unset($contracts[$ci]);
                            // }
                        }
                    // }
                }

            }

            return $result;

    }
}
