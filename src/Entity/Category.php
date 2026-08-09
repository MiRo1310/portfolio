<?php

namespace App\Entity;

use App\Shop\Category\Repository\CategoryRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\String\Slugger\AsciiSlugger;

#[ORM\HasLifecycleCallbacks]
#[ORM\Entity(repositoryClass: CategoryRepository::class)]
class Category
{
    /*
    * Timestampable trait
    */
    use Timestampable;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\ManyToOne(targetEntity: self::class, inversedBy: 'children')]
    private ?Category $parent = null;

    #[ORM\OneToMany(targetEntity: self::class, mappedBy: 'parent', fetch: 'EAGER')]
    private Collection $children;

    #[ORM\ManyToMany(targetEntity: Product::class, mappedBy: 'categories')]
    private Collection $products;

    #[ORM\Column(length: 255)]
    private string $slug;

    /**
     * @return string
     */
    public function getSlug(): string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): void
    {
        $this->slug = $slug;
    }

    public function __construct()
    {
        $this->children = new ArrayCollection();
        $this->products = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
        $this->updateSlug();
    }

    private function updateChildrenSlugs(): void
    {
        foreach ($this->children as $child) {
            $child->updateSlug();
        }
    }

    private function updateSlug(): void
    {
        $ancestors = $this->getAncestors();
        $slugger = new AsciiSlugger();
        $names = array_map(fn(Category $category) => (string)$slugger->slug($category->getName())->lower(), $ancestors);

        $slug = implode('/', $names);

        $this->setSlug($slug);
        $this->updateChildrenSlugs();
    }

    public function getParent(): ?Category
    {
        return $this->parent;
    }

    public function getChildren(): Collection
    {
        return $this->children;
    }

    public function addChild(Category $child): void
    {
        if (!$this->children->contains($child)) {
            $this->children->add($child);
            $child->setParent($this);
        }
    }

    public function removeChild(Category $child): void
    {
        if ($this->children->removeElement($child)) {
            if ($child->getParent() === $this) {
                $child->setParent(null);
            }
        }
    }

    public function setParent(?Category $parent): void
    {
        $this->parent = $parent;
        $this->updateSlug();
    }

    /**
     * @return Collection
     */
    public function getProducts(): Collection
    {
        return $this->products;
    }

    public function getPath(): string
    {
        $path = $this->recursiveGetPath($this->getParent());

        return trim($path . '/' . $this->getName(), '/');
    }

    private function recursiveGetPath(?Category $parent): ?string
    {

        if ($parent !== null) {
            return trim('/' . $parent->getName() . $parent->recursiveGetPath($parent->getParent()));
        }

        return "";
    }

    /**
     * @return Category[] array
     */
    public function getAncestors(): array
    {
        $ancestors = $this->getRecursiveGetCategories($this->getParent(), []);
        $ancestors[] = $this;
        return $ancestors;
    }

    /**
     * @param Category|null $parent
     * @param array $array
     * @return Category[] array
     */
    private function getRecursiveGetCategories(?Category $parent, array $array): array
    {
        if ($parent !== null) {
            $array = $this->getRecursiveGetCategories($parent->getParent(), $array);
            $array[] = $parent;
        }

        return $array;
    }

}
