<?php

namespace Voidhash\Generated\Core\Model;

class ErrorIssueMissingSymbols
{
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     * What to upload: a source map (`javascript`), a dSYM (`apple`) or an R8 mapping (`android`).
     *
     * @var string
     */
    protected $kind;
    /**
     * The script, binary or app version it is missing for.
     *
     * @var string
     */
    protected $name;
    /**
     * The command that uploads it. The paths in it are where builds usually leave the files.
     *
     * @var string
     */
    protected $command;
    /**
     * What to upload: a source map (`javascript`), a dSYM (`apple`) or an R8 mapping (`android`).
     *
     * @return string
     */
    public function getKind(): string
    {
        return $this->kind;
    }
    /**
     * What to upload: a source map (`javascript`), a dSYM (`apple`) or an R8 mapping (`android`).
     *
     * @param string $kind
     *
     * @return self
     */
    public function setKind(string $kind): self
    {
        $this->initialized['kind'] = true;
        $this->kind = $kind;
        return $this;
    }
    /**
     * The script, binary or app version it is missing for.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * The script, binary or app version it is missing for.
     *
     * @param string $name
     *
     * @return self
     */
    public function setName(string $name): self
    {
        $this->initialized['name'] = true;
        $this->name = $name;
        return $this;
    }
    /**
     * The command that uploads it. The paths in it are where builds usually leave the files.
     *
     * @return string
     */
    public function getCommand(): string
    {
        return $this->command;
    }
    /**
     * The command that uploads it. The paths in it are where builds usually leave the files.
     *
     * @param string $command
     *
     * @return self
     */
    public function setCommand(string $command): self
    {
        $this->initialized['command'] = true;
        $this->command = $command;
        return $this;
    }
}